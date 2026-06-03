import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ reservation = null, guests = [], rooms = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        reservation_id: reservation?.id || '',
        guest_id: reservation?.guest_id || '',
        room_id: reservation?.room_id || '',
        check_in: new Date().toISOString().split('T')[0],
        check_in_time: new Date().toTimeString().slice(0, 5),
        id_type: '',
        id_number: '',
        advance_payment: 0,
        payment_method: 'cash',
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('pms.check-ins.store'));
    };

    return (
        <AuthenticatedLayout header="Process Check-in">
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Check-in Details</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Guest" options={guests.map((g) => ({ value: g.id, label: g.name }))} value={data.guest_id} onChange={(e) => setData('guest_id', e.target.value)} />
                            <Select label="Room" options={rooms.map((r) => ({ value: r.id, label: `${r.number} - ${r.room_type?.name}` }))} value={data.room_id} onChange={(e) => setData('room_id', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Check-in Date" type="date" value={data.check_in} onChange={(e) => setData('check_in', e.target.value)} />
                            <Input label="Check-in Time" type="time" value={data.check_in_time} onChange={(e) => setData('check_in_time', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="ID Type" value={data.id_type} onChange={(e) => setData('id_type', e.target.value)} />
                            <Input label="ID Number" value={data.id_number} onChange={(e) => setData('id_number', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Advance Payment" type="number" value={data.advance_payment} onChange={(e) => setData('advance_payment', e.target.value)} />
                            <Select label="Payment Method" options={[{ value: 'cash', label: 'Cash' }, { value: 'card', label: 'Card' }, { value: 'upi', label: 'UPI' }, { value: 'bank', label: 'Bank Transfer' }]} value={data.payment_method} onChange={(e) => setData('payment_method', e.target.value)} />
                        </div>
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Process Check-in</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
