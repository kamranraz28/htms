import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';

export default function Form({ table = null, outlets = [] }) {
    const isEdit = !!table;
    const { data, setData, errors, processing, post, put } = useForm({
        number: table?.number || '',
        capacity: table?.capacity || 2,
        outlet_id: table?.outlet_id || '',
        status: table?.status || 'available',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('restaurant.tables.update', table.id));
        else post(route('restaurant.tables.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Table' : 'Add Table'}>
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Table' : 'Add New Table'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Table Number" required value={data.number} onChange={(e) => setData('number', e.target.value)} error={errors.number} />
                        <Input label="Capacity" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                        <Select label="Outlet" options={outlets.map((o) => ({ value: o.id, label: o.name }))} value={data.outlet_id} onChange={(e) => setData('outlet_id', e.target.value)} placeholder="Select outlet" />
                        <Select label="Status" options={[{ value: 'available', label: 'Available' }, { value: 'occupied', label: 'Occupied' }, { value: 'reserved', label: 'Reserved' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
