import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function RoomForm({ room = null, roomTypes = [], floors = [], buildings = [], statuses = [], onSubmit }) {
    const isEdit = !!room;
    const { data, setData, errors, processing, post, put } = useForm({
        number: room?.number || '',
        name: room?.name || '',
        room_type_id: room?.room_type_id || '',
        floor_id: room?.floor_id || '',
        building_id: room?.building_id || '',
        base_price: room?.base_price || room?.rate || 0,
        capacity: room?.capacity || room?.max_guests || 1,
        max_adults: room?.max_adults || 1,
        max_children: room?.max_children || 0,
        status: room?.status || 'available',
        amenities: room?.amenities || '',
        description: room?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('pms.rooms.update', room.id));
        } else {
            post(route('pms.rooms.store'));
        }
    };

    const statusOptions = (statuses || []).length > 0 ? statuses : [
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
                    <CardTitle>{isEdit ? 'Edit Room' : 'Add New Room'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Room Number" required value={data.number} onChange={(e) => setData('number', e.target.value)} error={errors.number} />
                        <Input label="Room Name" value={data.name} onChange={(e) => setData('name', e.target.value)} />
                        <Select label="Room Type" options={roomTypes.map((rt) => ({ value: rt.id, label: rt.name }))} value={data.room_type_id} onChange={(e) => setData('room_type_id', e.target.value)} error={errors.room_type_id} placeholder="Select type" />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Select label="Building" options={buildings.map((b) => ({ value: b.id, label: b.name }))} value={data.building_id} onChange={(e) => setData('building_id', e.target.value)} placeholder="Select building" />
                        <Select label="Floor" options={floors.map((f) => ({ value: f.id, label: f.name }))} value={data.floor_id} onChange={(e) => setData('floor_id', e.target.value)} placeholder="Select floor" />
                        <Select label="Status" options={statusOptions} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <Input label="Base Price" type="number" step="0.01" value={data.base_price} onChange={(e) => setData('base_price', e.target.value)} error={errors.base_price} />
                        <Input label="Max Capacity" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                        <Input label="Max Adults" type="number" value={data.max_adults} onChange={(e) => setData('max_adults', e.target.value)} />
                        <Input label="Max Children" type="number" value={data.max_children} onChange={(e) => setData('max_children', e.target.value)} />
                    </div>

                    <Textarea label="Amenities" value={data.amenities} onChange={(e) => setData('amenities', e.target.value)} placeholder="WiFi, AC, TV, Mini-bar..." />
                    <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Room' : 'Create Room'}</Button>
                </div>
            </Card>
        </form>
    );
}
