import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ vehicle = null }) {
    const isEdit = !!vehicle;
    const { data, setData, errors, processing, post, put } = useForm({
        name: vehicle?.name || '',
        registration_number: vehicle?.registration_number || '',
        type: vehicle?.type || 'sedan',
        capacity: vehicle?.capacity || 4,
        make: vehicle?.make || '',
        model: vehicle?.model || '',
        year: vehicle?.year || '',
        status: vehicle?.status || 'available',
        notes: vehicle?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('transport.vehicles.update', vehicle.id));
        else post(route('transport.vehicles.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Vehicle' : 'Add Vehicle'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Vehicle' : 'Add New Vehicle'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Vehicle Name" value={data.name} onChange={(e) => setData('name', e.target.value)} />
                        <Input label="Registration Number" required value={data.registration_number} onChange={(e) => setData('registration_number', e.target.value)} error={errors.registration_number} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Type" options={[{ value: 'sedan', label: 'Sedan' }, { value: 'suv', label: 'SUV' }, { value: 'hatchback', label: 'Hatchback' }, { value: 'luxury', label: 'Luxury' }, { value: 'van', label: 'Van' }, { value: 'bus', label: 'Bus' }]} value={data.type} onChange={(e) => setData('type', e.target.value)} />
                            <Input label="Capacity (persons)" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Make" value={data.make} onChange={(e) => setData('make', e.target.value)} />
                            <Input label="Model" value={data.model} onChange={(e) => setData('model', e.target.value)} />
                            <Input label="Year" value={data.year} onChange={(e) => setData('year', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'available', label: 'Available' }, { value: 'in_use', label: 'In Use' }, { value: 'maintenance', label: 'Maintenance' }, { value: 'retired', label: 'Retired' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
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
