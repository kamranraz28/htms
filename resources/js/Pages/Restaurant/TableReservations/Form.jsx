import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ reservation = null, tables = [] }) {
    const isEdit = !!reservation;
    const { data, setData, errors, processing, post, put } = useForm({
        table_id: reservation?.table_id || '',
        guest_name: reservation?.guest_name || '',
        guest_phone: reservation?.guest_phone || '',
        guest_email: reservation?.guest_email || '',
        date: reservation?.date || '',
        time: reservation?.time || '',
        guest_count: reservation?.guest_count || 2,
        status: reservation?.status || 'pending',
        notes: reservation?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('restaurant.table-reservations.update', reservation.id));
        else post(route('restaurant.table-reservations.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Reservation' : 'New Table Reservation'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Reservation' : 'New Table Reservation'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Table" options={tables.map((t) => ({ value: t.id, label: `Table ${t.number} (Capacity: ${t.capacity})` }))} value={data.table_id} onChange={(e) => setData('table_id', e.target.value)} error={errors.table_id} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Guest Name" required value={data.guest_name} onChange={(e) => setData('guest_name', e.target.value)} error={errors.guest_name} />
                            <Input label="Phone" value={data.guest_phone} onChange={(e) => setData('guest_phone', e.target.value)} />
                        </div>
                        <Input label="Email" type="email" value={data.guest_email} onChange={(e) => setData('guest_email', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Date" type="date" value={data.date} onChange={(e) => setData('date', e.target.value)} error={errors.date} />
                            <Input label="Time" type="time" value={data.time} onChange={(e) => setData('time', e.target.value)} error={errors.time} />
                            <Input label="Guest Count" type="number" min="1" value={data.guest_count} onChange={(e) => setData('guest_count', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'pending', label: 'Pending' }, { value: 'confirmed', label: 'Confirmed' }, { value: 'cancelled', label: 'Cancelled' }, { value: 'seated', label: 'Seated' }, { value: 'completed', label: 'Completed' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
