import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function MenuItemForm({ item = null, categories = [], outlets = [], onSubmit }) {
    const isEdit = !!item;
    const { data, setData, errors, processing, post, put } = useForm({
        name: item?.name || '',
        category_id: item?.category_id || '',
        outlet_id: item?.outlet_id || '',
        price: item?.price || 0,
        cost: item?.cost_price || item?.cost || 0,
        tax_percentage: item?.tax_percentage || 0,
        is_vegetarian: item?.is_vegetarian || false,
        is_available: item?.is_available ?? true,
        description: item?.description || '',
        ingredients: item?.ingredients ? (Array.isArray(item.ingredients) ? item.ingredients.join(', ') : item.ingredients) : '',
        sort_order: item?.sort_order || 0,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('restaurant.menu-items.update', item.id));
        } else {
            post(route('restaurant.menu-items.store'));
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Edit Menu Item' : 'Add Menu Item'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2">
                        <Input label="Item Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Select label="Category" required options={categories.map((c) => ({ value: c.id, label: c.name }))} value={data.category_id} onChange={(e) => setData('category_id', e.target.value)} error={errors.category_id} placeholder="Select category" />
                    </div>

                    <Select label="Outlet" options={outlets.map((o) => ({ value: o.id, label: o.name }))} value={data.outlet_id} onChange={(e) => setData('outlet_id', e.target.value)} error={errors.outlet_id} placeholder="Select outlet" />

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <Input label="Price (₹)" type="number" step="0.01" value={data.price} onChange={(e) => setData('price', e.target.value)} error={errors.price} />
                        <Input label="Cost (₹)" type="number" step="0.01" value={data.cost} onChange={(e) => setData('cost', e.target.value)} error={errors.cost} />
                        <Input label="Tax %" type="number" step="0.01" value={data.tax_percentage} onChange={(e) => setData('tax_percentage', e.target.value)} error={errors.tax_percentage} />
                        <Input label="Sort Order" type="number" value={data.sort_order} onChange={(e) => setData('sort_order', e.target.value)} error={errors.sort_order} />
                    </div>

                    <div className="flex gap-6">
                        <label className="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" checked={data.is_vegetarian} onChange={(e) => setData('is_vegetarian', e.target.checked)} className="rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900" />
                            Vegetarian
                        </label>
                        <label className="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" checked={data.is_available} onChange={(e) => setData('is_available', e.target.checked)} className="rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900" />
                            Available
                        </label>
                    </div>

                    <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} error={errors.description} />
                    <Textarea label="Ingredients (comma-separated)" value={data.ingredients} onChange={(e) => setData('ingredients', e.target.value)} error={errors.ingredients} placeholder="List ingredients separated by commas" />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Item' : 'Create Item'}</Button>
                </div>
            </Card>
        </form>
    );
}
