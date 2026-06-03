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
        cost: item?.cost || 0,
        unit: item?.unit || '',
        tax_percentage: item?.tax_percentage || 0,
        is_vegetarian: item?.is_vegetarian || false,
        is_available: item?.is_available ?? true,
        description: item?.description || '',
        ingredients: item?.ingredients || '',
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
                        <Select label="Category" options={categories.map((c) => ({ value: c.id, label: c.name }))} value={data.category_id} onChange={(e) => setData('category_id', e.target.value)} error={errors.category_id} placeholder="Select category" />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <Input label="Price (₹)" type="number" step="0.01" value={data.price} onChange={(e) => setData('price', e.target.value)} error={errors.price} />
                        <Input label="Cost (₹)" type="number" step="0.01" value={data.cost} onChange={(e) => setData('cost', e.target.value)} />
                        <Input label="Unit" value={data.unit} onChange={(e) => setData('unit', e.target.value)} placeholder="Plate, Bowl, etc." />
                        <Input label="Tax %" type="number" step="0.01" value={data.tax_percentage} onChange={(e) => setData('tax_percentage', e.target.value)} />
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

                    <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    <Textarea label="Ingredients" value={data.ingredients} onChange={(e) => setData('ingredients', e.target.value)} placeholder="List ingredients separated by commas" />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Item' : 'Create Item'}</Button>
                </div>
            </Card>
        </form>
    );
}
