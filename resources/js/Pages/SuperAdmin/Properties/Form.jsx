import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ property = null }) {
    const isEdit = !!property;
    const { data, setData, errors, processing, post, put } = useForm({
        name: property?.name || '',
        code: property?.code || '',
        location: property?.location || '',
        address: property?.address || '',
        city: property?.city || '',
        state: property?.state || '',
        country: property?.country || 'IN',
        contact_name: property?.contact_name || '',
        contact_email: property?.contact_email || '',
        contact_phone: property?.contact_phone || '',
        status: property?.status || 'active',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('super-admin.properties.update', property.id));
        else post(route('super-admin.properties.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Property' : 'Add Property'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Property' : 'Add New Property'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Property Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                            <Input label="Code" value={data.code} onChange={(e) => setData('code', e.target.value)} error={errors.code} />
                        </div>
                        <Textarea label="Address" value={data.address} onChange={(e) => setData('address', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="City" value={data.city} onChange={(e) => setData('city', e.target.value)} />
                            <Input label="State" value={data.state} onChange={(e) => setData('state', e.target.value)} />
                            <Input label="Country" value={data.country} onChange={(e) => setData('country', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Contact Name" value={data.contact_name} onChange={(e) => setData('contact_name', e.target.value)} />
                            <Input label="Contact Email" type="email" value={data.contact_email} onChange={(e) => setData('contact_email', e.target.value)} />
                            <Input label="Contact Phone" value={data.contact_phone} onChange={(e) => setData('contact_phone', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update Property' : 'Create Property'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
