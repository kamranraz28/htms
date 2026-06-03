import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ outlet = null }) {
    const isEdit = !!outlet;
    const { data, setData, errors, processing, post, put } = useForm({
        name: outlet?.name || '',
        type: outlet?.type || 'restaurant',
        capacity: outlet?.capacity || 0,
        location: outlet?.location || '',
        contact: outlet?.contact || '',
        status: outlet?.status || 'active',
        description: outlet?.description || '',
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
                        <Input label="Outlet Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Type" options={[{ value: 'restaurant', label: 'Restaurant' }, { value: 'bar', label: 'Bar' }, { value: 'cafe', label: 'Cafe' }, { value: 'poolside', label: 'Poolside' }, { value: 'room_service', label: 'Room Service' }]} value={data.type} onChange={(e) => setData('type', e.target.value)} />
                            <Input label="Capacity (seats)" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                        </div>
                        <Input label="Location" value={data.location} onChange={(e) => setData('location', e.target.value)} />
                        <Input label="Contact" value={data.contact} onChange={(e) => setData('contact', e.target.value)} />
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
