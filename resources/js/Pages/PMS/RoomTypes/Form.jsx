import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ roomType = null }) {
    const isEdit = !!roomType;
    const { data, setData, errors, processing, post, put } = useForm({
        name: roomType?.name || '',
        base_price: roomType?.base_price || 0,
        capacity: roomType?.capacity || 1,
        max_adults: roomType?.max_adults || 1,
        max_children: roomType?.max_children || 0,
        size_sqft: roomType?.size_sqft || '',
        amenities: roomType?.amenities || '',
        description: roomType?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('pms.room-types.update', roomType.id));
        else post(route('pms.room-types.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Room Type' : 'Add Room Type'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Room Type' : 'Add New Room Type'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Base Price" type="number" value={data.base_price} onChange={(e) => setData('base_price', e.target.value)} error={errors.base_price} />
                            <Input label="Size (sq.ft)" value={data.size_sqft} onChange={(e) => setData('size_sqft', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Capacity" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                            <Input label="Max Adults" type="number" value={data.max_adults} onChange={(e) => setData('max_adults', e.target.value)} />
                            <Input label="Max Children" type="number" value={data.max_children} onChange={(e) => setData('max_children', e.target.value)} />
                        </div>
                        <Textarea label="Amenities" value={data.amenities} onChange={(e) => setData('amenities', e.target.value)} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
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
