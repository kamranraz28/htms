import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ item = null, rooms = [], properties = [] }) {
    const isEdit = !!item;
    const { data, setData, errors, processing, post, put } = useForm({
        property_id: item?.property_id || '',
        branch_id: item?.branch_id || '',
        room_id: item?.room_id || '',
        guest_id: item?.guest_id || '',
        item_type: item?.item_type || '',
        quantity: item?.quantity || 1,
        service_type: item?.service_type || 'wash',
        total_charge: item?.total_charge || '',
        received_at: item?.received_at || '',
        notes: item?.notes || '',
        status: item?.status || 'pending',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('housekeeping.laundry.update', item.id));
        else post(route('housekeeping.laundry.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Laundry' : 'New Laundry'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Laundry Item' : 'Add Laundry Item'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        {!isEdit && (
                            <div className="grid gap-4 sm:grid-cols-2">
                                <Select label="Property" options={properties.map((p) => ({ value: p.id, label: p.name }))} value={data.property_id} onChange={(e) => setData('property_id', e.target.value)} placeholder="Select property" error={errors.property_id} />
                                <Select label="Room" options={[{ value: '', label: 'No room' }, ...rooms.map((r) => ({ value: r.id, label: `${r.room_number || r.number} - ${r.room_type?.name || ''}` }))]} value={data.room_id} onChange={(e) => setData('room_id', e.target.value)} error={errors.room_id} />
                            </div>
                        )}
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Item Type" required value={data.item_type} onChange={(e) => setData('item_type', e.target.value)} error={errors.item_type} />
                            <Input label="Quantity" type="number" min="1" required value={data.quantity} onChange={(e) => setData('quantity', e.target.value)} error={errors.quantity} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="Service Type" options={[
                                { value: 'wash', label: 'Wash' },
                                { value: 'dry_clean', label: 'Dry Clean' },
                                { value: 'iron', label: 'Iron' },
                                { value: 'dry_wash', label: 'Dry Wash' },
                                { value: 'press_only', label: 'Press Only' },
                            ]} value={data.service_type} onChange={(e) => setData('service_type', e.target.value)} error={errors.service_type} />
                            <Select label="Status" options={[
                                { value: 'pending', label: 'Pending' },
                                { value: 'picked_up', label: 'Picked Up' },
                                { value: 'processing', label: 'Processing' },
                                { value: 'ready', label: 'Ready' },
                                { value: 'delivered', label: 'Delivered' },
                                { value: 'cancelled', label: 'Cancelled' },
                            ]} value={data.status} onChange={(e) => setData('status', e.target.value)} error={errors.status} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Total Charge" type="number" step="0.01" min="0" required value={data.total_charge} onChange={(e) => setData('total_charge', e.target.value)} error={errors.total_charge} />
                            <Input label="Received At" type="datetime-local" value={data.received_at} onChange={(e) => setData('received_at', e.target.value)} error={errors.received_at} />
                        </div>
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} error={errors.notes} />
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
