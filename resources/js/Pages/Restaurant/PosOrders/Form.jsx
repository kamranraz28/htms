import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';
import { formatCurrency } from '@/Lib/utils';

export default function Form({ outlets = [], tables = [], menuItems = [] }) {
    const [orderItems, setOrderItems] = useState([]);
    const [selectedItem, setSelectedItem] = useState('');
    const [quantity, setQuantity] = useState(1);

    const { data, setData, errors, processing, post } = useForm({
        outlet_id: '',
        table_id: '',
        customer_name: '',
        items: [],
        total: 0,
        payment_method: 'cash',
    });

    const addItem = () => {
        if (!selectedItem) return;
        const item = menuItems.find((m) => m.id == selectedItem);
        if (!item) return;
        const existing = orderItems.findIndex((oi) => oi.menu_item_id == selectedItem);
        if (existing >= 0) {
            const updated = [...orderItems];
            updated[existing].quantity += quantity;
            updated[existing].total = updated[existing].quantity * updated[existing].price;
            setOrderItems(updated);
        } else {
            setOrderItems([...orderItems, { menu_item_id: item.id, name: item.name, price: item.price, quantity, total: item.price * quantity }]);
        }
        setSelectedItem('');
        setQuantity(1);
    };

    const removeItem = (index) => {
        setOrderItems(orderItems.filter((_, i) => i !== index));
    };

    const total = orderItems.reduce((sum, item) => sum + item.total, 0);

    const handleSubmit = (e) => {
        e.preventDefault();
        data.items = orderItems;
        data.total = total;
        post(route('restaurant.pos-orders.store'));
    };

    return (
        <AuthenticatedLayout header="New POS Order">
            <form onSubmit={handleSubmit} className="max-w-4xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>Order Details</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Outlet" options={outlets.map((o) => ({ value: o.id, label: o.name }))} value={data.outlet_id} onChange={(e) => setData('outlet_id', e.target.value)} />
                            <Select label="Table" options={[{ value: '', label: 'Takeaway' }, ...tables.map((t) => ({ value: t.id, label: `Table ${t.number}` }))]} value={data.table_id} onChange={(e) => setData('table_id', e.target.value)} />
                        </div>
                        <Input label="Customer Name" value={data.customer_name} onChange={(e) => setData('customer_name', e.target.value)} />
                    </CardContent>
                </Card>

                <Card glass>
                    <CardHeader><CardTitle>Order Items</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="flex gap-2">
                            <Select options={menuItems.map((m) => ({ value: m.id, label: `${m.name} - ${formatCurrency(m.price)}` }))} value={selectedItem} onChange={(e) => setSelectedItem(e.target.value)} placeholder="Select item" className="flex-1" />
                            <Input type="number" min="1" value={quantity} onChange={(e) => setQuantity(Number(e.target.value))} className="w-20" />
                            <Button type="button" onClick={addItem}>Add</Button>
                        </div>
                        {orderItems.length > 0 && (
                            <div className="divide-y divide-gray-200 dark:divide-gray-800">
                                {orderItems.map((item, i) => (
                                    <div key={i} className="flex items-center justify-between py-2">
                                        <div><p className="text-sm font-medium text-gray-900 dark:text-white">x{item.quantity} {item.name}</p>
                                        <p className="text-xs text-gray-500">{formatCurrency(item.price)} each</p></div>
                                        <div className="flex items-center gap-3">
                                            <span className="font-medium">{formatCurrency(item.total)}</span>
                                            <button type="button" onClick={() => removeItem(i)} className="text-red-500 text-xs">Remove</button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                        <div className="flex justify-end border-t pt-3 dark:border-gray-800">
                            <div className="text-right">
                                <p className="text-sm text-gray-500">Total</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">{formatCurrency(total)}</p>
                            </div>
                        </div>
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing || orderItems.length === 0}>Place Order</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
