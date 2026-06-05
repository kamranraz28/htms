import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ reservation = null, outlets = [], tables = [] }) {
    const isEdit = !!reservation;
    const guest = reservation?.guest;
    const { data, setData, errors, processing, post, put } = useForm({
        outlet_id: reservation?.outlet_id || (outlets[0]?.id || ''),
        table_id: reservation?.table_id || '',
        guest_name: guest ? `${guest.first_name} ${guest.last_name}`.trim() : '',
        guest_phone: guest?.phone || '',
        guest_email: guest?.email || '',
        reservation_date: reservation?.reservation_date || '',
        reservation_time: reservation?.reservation_time ? reservation.reservation_time.substring(0, 5) : '',
        guests_count: reservation?.guests_count || 2,
        special_requests: reservation?.special_requests || '',
        status: reservation?.status || 'pending',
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
                        <Select label="Outlet" options={outlets.map((o) => ({ value: o.id, label: o.name }))} value={data.outlet_id} onChange={(e) => setData('outlet_id', e.target.value)} error={errors.outlet_id} placeholder="Select an outlet" required />
                        <Select label="Table" options={tables.map((t) => ({ value: t.id, label: `Table ${t.table_number} (Capacity: ${t.capacity})` }))} value={data.table_id} onChange={(e) => setData('table_id', e.target.value)} error={errors.table_id} placeholder="Select a table" required />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Guest Name" required value={data.guest_name} onChange={(e) => setData('guest_name', e.target.value)} error={errors.guest_name} />
                            <Input label="Phone" value={data.guest_phone} onChange={(e) => setData('guest_phone', e.target.value)} error={errors.guest_phone} />
                        </div>
                        <Input label="Email" type="email" value={data.guest_email} onChange={(e) => setData('guest_email', e.target.value)} error={errors.guest_email} />
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Date" type="date" value={data.reservation_date} onChange={(e) => setData('reservation_date', e.target.value)} error={errors.reservation_date} />
                            <Input label="Time" type="time" value={data.reservation_time} onChange={(e) => setData('reservation_time', e.target.value)} error={errors.reservation_time} />
                            <Input label="Guest Count" type="number" min="1" value={data.guests_count} onChange={(e) => setData('guests_count', e.target.value)} error={errors.guests_count} />
                        </div>
                        <Select label="Status" options={[{ value: 'pending', label: 'Pending' }, { value: 'confirmed', label: 'Confirmed' }, { value: 'cancelled', label: 'Cancelled' }, { value: 'seated', label: 'Seated' }, { value: 'completed', label: 'Completed' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Special Requests" value={data.special_requests} onChange={(e) => setData('special_requests', e.target.value)} error={errors.special_requests} />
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
