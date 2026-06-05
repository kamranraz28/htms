import { useState } from 'react';
import { useForm, usePage } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';
import { formatCurrency } from '@/Lib/utils';

export default function Form({ outlets = [], tables = [], menuItems = [] }) {
    const { errors: pageErrors } = usePage().props;

    const { data, setData, errors, processing, post } = useForm({
        outlet_id: '',
        table_id: '',
        customer_name: '',
        items: [],
        total: 0,
    });

    const serverError = pageErrors?.error || pageErrors?.success || null;

    const [selectedItem, setSelectedItem] = useState('');
    const [quantity, setQuantity] = useState(1);

    const selectedMenuItem = menuItems.find((m) => m.id == selectedItem);
    const lineSubtotal = selectedMenuItem ? selectedMenuItem.price * quantity : 0;

    const addItem = () => {
        if (!selectedItem) return;
        const item = menuItems.find((m) => m.id == selectedItem);
        if (!item) return;
        const items = [...data.items];
        const existing = items.findIndex((oi) => oi.menu_item_id == selectedItem);
        if (existing >= 0) {
            items[existing].quantity += quantity;
            items[existing].total = items[existing].quantity * items[existing].price;
        } else {
            items.push({ menu_item_id: item.id, name: item.name, price: item.price, quantity, total: item.price * quantity });
        }
        setData('items', items);
        setData('total', items.reduce((sum, i) => sum + i.total, 0));
        setSelectedItem('');
        setQuantity(1);
    };

    const removeItem = (index) => {
        const items = data.items.filter((_, i) => i !== index);
        setData('items', items);
        setData('total', items.reduce((sum, i) => sum + i.total, 0));
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('restaurant.pos-orders.store'));
    };

    return (
        <AuthenticatedLayout header="New POS Order">
            <form onSubmit={handleSubmit} className="max-w-4xl mx-auto space-y-6">
                {serverError && (
                    <div className="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg px-4 py-3 text-sm text-red-600 dark:text-red-400">
                        {serverError}
                    </div>
                )}
                <Card glass>
                    <CardHeader><CardTitle>Order Details</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Outlet" options={outlets.map((o) => ({ value: o.id, label: o.name }))} value={data.outlet_id} onChange={(e) => setData('outlet_id', e.target.value)} error={errors.outlet_id} />
                            <Select label="Table" options={[{ value: '', label: 'Takeaway' }, ...tables.map((t) => ({ value: t.id, label: `Table ${t.table_number}` }))]} value={data.table_id} onChange={(e) => setData('table_id', e.target.value)} />
                        </div>
                        <Input label="Customer Name" value={data.customer_name} onChange={(e) => setData('customer_name', e.target.value)} error={errors.customer_name} />
                    </CardContent>
                </Card>

                <Card glass>
                    <CardHeader><CardTitle>Order Items</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        {errors.items && <p className="text-sm text-red-500">{errors.items}</p>}
                        <div className="flex gap-2 items-end">
                            <Select options={menuItems.map((m) => ({ value: m.id, label: `${m.name} - ${formatCurrency(m.price)}` }))} value={selectedItem} onChange={(e) => setSelectedItem(e.target.value)} placeholder="Select item" className="flex-[2]" />
                            <Input label="Qty" type="number" min="1" value={quantity} onChange={(e) => setQuantity(Number(e.target.value))} className="w-20" />
                            <div className="pb-1">
                                <p className="mb-1 text-xs font-medium text-gray-500">Subtotal</p>
                                <p className="text-lg font-bold text-gray-900 dark:text-white min-w-[80px]">{formatCurrency(lineSubtotal)}</p>
                            </div>
                            <Button type="button" onClick={addItem}>Add</Button>
                        </div>
                        {data.items.length > 0 && (
                            <div className="divide-y divide-gray-200 dark:divide-gray-800">
                                {data.items.map((item, i) => (
                                    <div key={i} className="flex items-center justify-between py-2">
                                        <p className="text-sm font-medium text-gray-900 dark:text-white">{item.name}</p>
                                        <div className="flex items-center gap-4 text-sm">
                                            <span className="text-gray-500">{formatCurrency(item.price)} x {item.quantity}</span>
                                            <span className="font-medium text-gray-900 dark:text-white w-20 text-right">{formatCurrency(item.total)}</span>
                                            <button type="button" onClick={() => removeItem(i)} className="text-red-500 text-xs">Remove</button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                        <div className="flex justify-end border-t pt-3 dark:border-gray-800">
                            <div className="text-right">
                                <p className="text-sm text-gray-500">Total</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">{formatCurrency(data.total)}</p>
                            </div>
                        </div>
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing || data.items.length === 0}>Place Order</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
