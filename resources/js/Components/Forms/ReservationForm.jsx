import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function ReservationForm({ reservation = null, guests = [], rooms = [], ratePlans = [], onSubmit }) {
    const isEdit = !!reservation;
    const { data, setData, errors, processing, post, put } = useForm({
        guest_id: reservation?.guest_id || '',
        room_id: reservation?.room_id || '',
        rate_plan_id: reservation?.rate_plan_id || '',
        check_in: reservation?.check_in || '',
        check_out: reservation?.check_out || '',
        adults: reservation?.adults || 1,
        children: reservation?.children || 0,
        status: reservation?.status || 'pending',
        source: reservation?.source || 'direct',
        total: reservation?.total || 0,
        paid: reservation?.paid || 0,
        notes: reservation?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('pms.reservations.update', reservation.id));
        } else {
            post(route('pms.reservations.store'));
        }
    };

    const statusOptions = [
        { value: 'pending', label: 'Pending' },
        { value: 'confirmed', label: 'Confirmed' },
        { value: 'checked_in', label: 'Checked In' },
        { value: 'checked_out', label: 'Checked Out' },
        { value: 'cancelled', label: 'Cancelled' },
    ];

    const sourceOptions = [
        { value: 'direct', label: 'Direct' },
        { value: 'online', label: 'Online' },
        { value: 'agent', label: 'Agent' },
        { value: 'walk_in', label: 'Walk-in' },
        { value: 'corporate', label: 'Corporate' },
    ];

    const roomStatusOptions = [
        { value: 'available', label: 'Available' },
        { value: 'occupied', label: 'Occupied' },
        { value: 'maintenance', label: 'Maintenance' },
        { value: 'dirty', label: 'Dirty' },
        { value: 'reserved', label: 'Reserved' },
    ];

    return (
        <form onSubmit={handleSubmit}>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Edit Reservation' : 'New Reservation'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2">
                        <Select label="Guest" options={guests.map((g) => ({ value: g.id, label: `${g.name} (${g.phone})` }))} value={data.guest_id} onChange={(e) => setData('guest_id', e.target.value)} error={errors.guest_id} placeholder="Select guest" />
                        <Select label="Room" options={rooms.map((r) => ({ value: r.id, label: `${r.number} - ${r.room_type?.name || r.type}` }))} value={data.room_id} onChange={(e) => setData('room_id', e.target.value)} error={errors.room_id} placeholder="Select room" />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Input label="Check-in Date" type="date" value={data.check_in} onChange={(e) => setData('check_in', e.target.value)} error={errors.check_in} />
                        <Input label="Check-out Date" type="date" value={data.check_out} onChange={(e) => setData('check_out', e.target.value)} error={errors.check_out} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <Input label="Adults" type="number" min="1" value={data.adults} onChange={(e) => setData('adults', e.target.value)} error={errors.adults} />
                        <Input label="Children" type="number" min="0" value={data.children} onChange={(e) => setData('children', e.target.value)} />
                        <Select label="Status" options={statusOptions} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Select label="Source" options={sourceOptions} value={data.source} onChange={(e) => setData('source', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Select label="Rate Plan" options={(ratePlans || []).map((r) => ({ value: r.id, label: r.name }))} value={data.rate_plan_id} onChange={(e) => setData('rate_plan_id', e.target.value)} placeholder="Select rate plan" />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Input label="Total Amount" type="number" step="0.01" value={data.total} onChange={(e) => setData('total', e.target.value)} error={errors.total} />
                        <Input label="Paid Amount" type="number" step="0.01" value={data.paid} onChange={(e) => setData('paid', e.target.value)} />
                    </div>

                    <Textarea label="Notes / Special Requests" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Reservation' : 'Create Reservation'}</Button>
                </div>
            </Card>
        </form>
    );
}
