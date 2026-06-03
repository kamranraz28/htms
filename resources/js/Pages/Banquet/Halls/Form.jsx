import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ hall = null }) {
    const isEdit = !!hall;
    const { data, setData, errors, processing, post, put } = useForm({
        name: hall?.name || '',
        capacity: hall?.capacity || 0,
        rate: hall?.rate || 0,
        status: hall?.status || 'active',
        description: hall?.description || '',
        amenities: hall?.amenities || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('banquet.halls.update', hall.id));
        else post(route('banquet.halls.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Hall' : 'Add Hall'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Hall' : 'Add New Hall'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Hall Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Capacity (guests)" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                            <Input label="Rate (₹)" type="number" value={data.rate} onChange={(e) => setData('rate', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }, { value: 'maintenance', label: 'Maintenance' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                        <Textarea label="Amenities" value={data.amenities} onChange={(e) => setData('amenities', e.target.value)} />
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
