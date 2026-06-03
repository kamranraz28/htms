import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ booking = null, halls = [] }) {
    const isEdit = !!booking;
    const { data, setData, errors, processing, post, put } = useForm({
        hall_id: booking?.hall_id || '',
        event_name: booking?.event_name || '',
        customer_name: booking?.customer_name || '',
        customer_phone: booking?.customer_phone || '',
        customer_email: booking?.customer_email || '',
        event_date: booking?.event_date || '',
        start_time: booking?.start_time || '',
        end_time: booking?.end_time || '',
        guest_count: booking?.guest_count || 0,
        total_amount: booking?.total_amount || 0,
        advance_paid: booking?.advance_paid || 0,
        status: booking?.status || 'pending',
        notes: booking?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('banquet.event-bookings.update', booking.id));
        else post(route('banquet.event-bookings.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Booking' : 'New Event Booking'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Booking' : 'New Event Booking'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Event Name" required value={data.event_name} onChange={(e) => setData('event_name', e.target.value)} error={errors.event_name} />
                        <Select label="Hall" options={halls.map((h) => ({ value: h.id, label: `${h.name} (Capacity: ${h.capacity})` }))} value={data.hall_id} onChange={(e) => setData('hall_id', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Customer Name" value={data.customer_name} onChange={(e) => setData('customer_name', e.target.value)} />
                            <Input label="Phone" value={data.customer_phone} onChange={(e) => setData('customer_phone', e.target.value)} />
                        </div>
                        <Input label="Email" type="email" value={data.customer_email} onChange={(e) => setData('customer_email', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Event Date" type="date" value={data.event_date} onChange={(e) => setData('event_date', e.target.value)} error={errors.event_date} />
                            <Input label="Guest Count" type="number" value={data.guest_count} onChange={(e) => setData('guest_count', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Time" type="time" value={data.start_time} onChange={(e) => setData('start_time', e.target.value)} />
                            <Input label="End Time" type="time" value={data.end_time} onChange={(e) => setData('end_time', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Total Amount" type="number" value={data.total_amount} onChange={(e) => setData('total_amount', e.target.value)} />
                            <Input label="Advance Paid" type="number" value={data.advance_paid} onChange={(e) => setData('advance_paid', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'pending', label: 'Pending' }, { value: 'confirmed', label: 'Confirmed' }, { value: 'completed', label: 'Completed' }, { value: 'cancelled', label: 'Cancelled' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
