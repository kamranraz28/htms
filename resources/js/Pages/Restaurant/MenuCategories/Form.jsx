import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ category = null, outlets = [], properties = [] }) {
    const isEdit = !!category;
    const { data, setData, errors, processing, post, put, transform } = useForm({
        name: category?.name || '',
        outlet_id: category?.outlet_id ?? '',
        property_id: category?.property_id ?? properties[0]?.id ?? '',
        sort_order: category?.sort_order ?? 0,
        description: category?.description || '',
        is_active: category?.is_active ?? true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        transform((formData) => ({
            ...formData,
            outlet_id: formData.outlet_id || null,
            property_id: formData.property_id || null,
        }));
        if (isEdit) put(route('restaurant.menu-categories.update', category.id));
        else post(route('restaurant.menu-categories.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Category' : 'Add Category'}>
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Menu Category' : 'Add Menu Category'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Category Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Sort Order" type="number" value={data.sort_order} onChange={(e) => setData('sort_order', e.target.value)} />
                        <div>
                            <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Outlet</label>
                            <select
                                value={data.outlet_id}
                                onChange={(e) => setData('outlet_id', e.target.value)}
                                className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                            >
                                <option value="">All outlets</option>
                                {outlets.map((o) => (
                                    <option key={o.id} value={o.id}>{o.name}</option>
                                ))}
                            </select>
                            {errors.outlet_id && <p className="mt-1 text-xs text-red-500">{errors.outlet_id}</p>}
                        </div>
                        {properties.length > 0 && (
                            <div>
                                <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Property <span className="text-red-500">*</span></label>
                                <select
                                    value={data.property_id}
                                    onChange={(e) => setData('property_id', e.target.value)}
                                    className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                    <option value="">Select property</option>
                                    {properties.map((p) => (
                                        <option key={p.id} value={p.id}>{p.name}</option>
                                    ))}
                                </select>
                                {errors.property_id && <p className="mt-1 text-xs text-red-500">{errors.property_id}</p>}
                            </div>
                        )}
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                        {isEdit && (
                            <div>
                                <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <select
                                    value={String(data.is_active)}
                                    onChange={(e) => setData('is_active', e.target.value === 'true')}
                                    className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                    <option value="true">Active</option>
                                    <option value="false">Inactive</option>
                                </select>
                            </div>
                        )}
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
