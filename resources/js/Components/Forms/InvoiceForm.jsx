import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';
import { formatCurrency } from '@/Lib/utils';

export default function InvoiceForm({ invoice = null, customers = [], onSubmit }) {
    const isEdit = !!invoice;
    const [items, setItems] = useState(invoice?.items || [{ description: '', quantity: 1, rate: 0, amount: 0 }]);

    const { data, setData, errors, processing, post, put } = useForm({
        customer_id: invoice?.customer_id || '',
        invoice_number: invoice?.invoice_number || '',
        date: invoice?.date || new Date().toISOString().split('T')[0],
        due_date: invoice?.due_date || '',
        status: invoice?.status || 'pending',
        subtotal: invoice?.subtotal || 0,
        tax: invoice?.tax || 0,
        discount: invoice?.discount || 0,
        total: invoice?.total || 0,
        notes: invoice?.notes || '',
        terms: invoice?.terms || '',
    });

    const addItem = () => {
        setItems([...items, { description: '', quantity: 1, rate: 0, amount: 0 }]);
    };

    const removeItem = (index) => {
        if (items.length <= 1) return;
        const newItems = items.filter((_, i) => i !== index);
        setItems(newItems);
        recalcTotals(newItems);
    };

    const updateItem = (index, field, value) => {
        const newItems = [...items];
        newItems[index] = { ...newItems[index], [field]: value };
        if (field === 'quantity' || field === 'rate') {
            newItems[index].amount = (Number(newItems[index].quantity) || 0) * (Number(newItems[index].rate) || 0);
        }
        setItems(newItems);
        recalcTotals(newItems);
    };

    const recalcTotals = (newItems) => {
        const subtotal = newItems.reduce((sum, item) => sum + (Number(item.amount) || 0), 0);
        setData('subtotal', subtotal);
        const tax = subtotal * 0.18;
        setData('tax', tax);
        setData('total', subtotal + tax - Number(data.discount || 0));
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        data.items = items;
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('accounting.invoices.update', invoice.id));
        } else {
            post(route('accounting.invoices.store'));
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Edit Invoice' : 'Generate Invoice'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Invoice #" value={data.invoice_number} onChange={(e) => setData('invoice_number', e.target.value)} error={errors.invoice_number} />
                        <Input label="Date" type="date" value={data.date} onChange={(e) => setData('date', e.target.value)} />
                        <Input label="Due Date" type="date" value={data.due_date} onChange={(e) => setData('due_date', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Select label="Customer" options={customers.map((c) => ({ value: c.id, label: c.name }))} value={data.customer_id} onChange={(e) => setData('customer_id', e.target.value)} error={errors.customer_id} placeholder="Select customer" />
                        <Select label="Status" options={[{ value: 'draft', label: 'Draft' }, { value: 'pending', label: 'Pending' }, { value: 'paid', label: 'Paid' }, { value: 'overdue', label: 'Overdue' }, { value: 'cancelled', label: 'Cancelled' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                    </div>

                    <div className="border-t border-gray-200 pt-4 dark:border-gray-800">
                        <div className="mb-3 flex items-center justify-between">
                            <h4 className="text-sm font-medium text-gray-900 dark:text-white">Invoice Items</h4>
                            <Button type="button" variant="outline" size="sm" onClick={addItem}>+ Add Item</Button>
                        </div>
                        <div className="space-y-3">
                            {items.map((item, i) => (
                                <div key={i} className="flex items-end gap-2 rounded-lg border border-gray-200 p-3 dark:border-gray-800">
                                    <div className="flex-1">
                                        <Input value={item.description} onChange={(e) => updateItem(i, 'description', e.target.value)} placeholder="Description" />
                                    </div>
                                    <div className="w-20">
                                        <Input type="number" min="1" value={item.quantity} onChange={(e) => updateItem(i, 'quantity', e.target.value)} placeholder="Qty" />
                                    </div>
                                    <div className="w-24">
                                        <Input type="number" step="0.01" value={item.rate} onChange={(e) => updateItem(i, 'rate', e.target.value)} placeholder="Rate" />
                                    </div>
                                    <div className="w-24 text-right text-sm font-medium text-gray-900 dark:text-white py-2">
                                        {formatCurrency(item.amount)}
                                    </div>
                                    <button type="button" onClick={() => removeItem(i)} className="p-2 text-red-500 hover:text-red-700">
                                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="flex justify-end">
                        <div className="w-64 space-y-2">
                            <div className="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Subtotal:</span>
                                <span>{formatCurrency(data.subtotal)}</span>
                            </div>
                            <div className="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Tax (18%):</span>
                                <span>{formatCurrency(data.tax)}</span>
                            </div>
                            <div className="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Discount:</span>
                                <Input type="number" step="0.01" value={data.discount} onChange={(e) => { setData('discount', e.target.value); setData('total', Number(data.subtotal) + Number(data.tax) - Number(e.target.value)); }} className="w-24 text-right" />
                            </div>
                            <div className="flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-gray-900 dark:text-white">
                                <span>Total:</span>
                                <span>{formatCurrency(data.total)}</span>
                            </div>
                        </div>
                    </div>

                    <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    <Textarea label="Terms & Conditions" value={data.terms} onChange={(e) => setData('terms', e.target.value)} />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Invoice' : 'Generate Invoice'}</Button>
                </div>
            </Card>
        </form>
    );
}
