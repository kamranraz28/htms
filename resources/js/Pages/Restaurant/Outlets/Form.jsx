import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ outlet = null, properties = [] }) {
    const isEdit = !!outlet;
    const defaultPropertyId = outlet?.property_id || properties[0]?.id || '';
    const { data, setData, errors, processing, post, put } = useForm({
        property_id: defaultPropertyId,
        branch_id: outlet?.branch_id || '',
        name: outlet?.name || '',
        code: outlet?.code || '',
        type: outlet?.type || 'restaurant',
        description: outlet?.description || '',
        phone: outlet?.phone || '',
        email: outlet?.email || '',
        floor: outlet?.floor || '',
        capacity: outlet?.capacity || '',
        is_active: outlet?.is_active ?? true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('restaurant.outlets.update', outlet.id));
        else post(route('restaurant.outlets.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Outlet' : 'Add Outlet'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Outlet' : 'Add New Outlet'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Outlet Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                            <Input label="Code" value={data.code} onChange={(e) => setData('code', e.target.value)} placeholder="e.g. MAIN-BAR-01" error={errors.code} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Type <span className="text-red-500">*</span></label>
                                <select
                                    value={data.type}
                                    onChange={(e) => setData('type', e.target.value)}
                                    className="flex h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                >
                                    <option value="restaurant">Restaurant</option>
                                    <option value="bar">Bar</option>
                                    <option value="cafe">Cafe</option>
                                    <option value="lounge">Lounge</option>
                                    <option value="banquet">Banquet</option>
                                    <option value="room_service">Room Service</option>
                                    <option value="pool_bar">Pool Bar</option>
                                    <option value="other">Other</option>
                                </select>
                                {errors.type && <p className="mt-1 text-xs text-red-500">{errors.type}</p>}
                            </div>
                            <Input label="Capacity (seats)" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} error={errors.capacity} />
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
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Phone" value={data.phone} onChange={(e) => setData('phone', e.target.value)} error={errors.phone} />
                            <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        </div>
                        <Input label="Floor / Location" value={data.floor} onChange={(e) => setData('floor', e.target.value)} error={errors.floor} />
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
