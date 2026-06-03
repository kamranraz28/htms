import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ item = null, categories = [], units = [] }) {
    const isEdit = !!item;
    const { data, setData, errors, processing, post, put } = useForm({
        name: item?.name || '',
        sku: item?.sku || '',
        category_id: item?.category_id || '',
        unit: item?.unit || 'pcs',
        opening_stock: item?.opening_stock || 0,
        reorder_level: item?.reorder_level || 0,
        unit_price: item?.unit_price || 0,
        status: item?.status || 'active',
        description: item?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('inventory.items.update', item.id));
        else post(route('inventory.items.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Item' : 'Add Item'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Inventory Item' : 'Add Inventory Item'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Item Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                            <Input label="SKU" value={data.sku} onChange={(e) => setData('sku', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Category" options={(categories || []).map((c) => ({ value: c.id, label: c.name }))} value={data.category_id} onChange={(e) => setData('category_id', e.target.value)} placeholder="Select category" />
                            <Select label="Unit" options={[{ value: 'pcs', label: 'Pieces' }, { value: 'kg', label: 'Kilogram' }, { value: 'ltr', label: 'Liter' }, { value: 'box', label: 'Box' }, { value: 'pack', label: 'Pack' }, { value: 'bottle', label: 'Bottle' }]} value={data.unit} onChange={(e) => setData('unit', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Opening Stock" type="number" value={data.opening_stock} onChange={(e) => setData('opening_stock', e.target.value)} />
                            <Input label="Reorder Level" type="number" value={data.reorder_level} onChange={(e) => setData('reorder_level', e.target.value)} />
                            <Input label="Unit Price" type="number" step="0.01" value={data.unit_price} onChange={(e) => setData('unit_price', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }, { value: 'discontinued', label: 'Discontinued' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update' : 'Create'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
