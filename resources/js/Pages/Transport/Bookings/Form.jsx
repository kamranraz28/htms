import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ vehicles = [], drivers = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        guest_name: '',
        guest_phone: '',
        vehicle_id: '',
        driver_id: '',
        pickup_location: '',
        dropoff_location: '',
        pickup_datetime: '',
        dropoff_datetime: '',
        status: 'pending',
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('transport.bookings.store'));
    };

    return (
        <AuthenticatedLayout header="New Transport Booking">
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>New Transport Booking</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Guest Name" required value={data.guest_name} onChange={(e) => setData('guest_name', e.target.value)} error={errors.guest_name} />
                            <Input label="Guest Phone" value={data.guest_phone} onChange={(e) => setData('guest_phone', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Vehicle" options={vehicles.map((v) => ({ value: v.id, label: `${v.name || v.registration_number} (${v.type})` }))} value={data.vehicle_id} onChange={(e) => setData('vehicle_id', e.target.value)} placeholder="Select vehicle" />
                            <Select label="Driver" options={drivers.map((d) => ({ value: d.id, label: d.name }))} value={data.driver_id} onChange={(e) => setData('driver_id', e.target.value)} placeholder="Select driver" />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Pickup Location" value={data.pickup_location} onChange={(e) => setData('pickup_location', e.target.value)} />
                            <Input label="Drop-off Location" value={data.dropoff_location} onChange={(e) => setData('dropoff_location', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Pickup Date & Time" type="datetime-local" value={data.pickup_datetime} onChange={(e) => setData('pickup_datetime', e.target.value)} error={errors.pickup_datetime} />
                            <Input label="Drop-off Date & Time" type="datetime-local" value={data.dropoff_datetime} onChange={(e) => setData('dropoff_datetime', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'pending', label: 'Pending' }, { value: 'confirmed', label: 'Confirmed' }, { value: 'in_progress', label: 'In Progress' }, { value: 'completed', label: 'Completed' }, { value: 'cancelled', label: 'Cancelled' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Create Booking</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
