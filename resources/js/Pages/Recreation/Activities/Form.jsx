import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ activity = null }) {
    const isEdit = !!activity;
    const { data, setData, errors, processing, post, put } = useForm({
        name: activity?.name || '',
        category: activity?.category || '',
        duration: activity?.duration || 60,
        price: activity?.price || 0,
        capacity: activity?.capacity || 1,
        min_age: activity?.min_age || 0,
        location: activity?.location || '',
        status: activity?.status || 'active',
        description: activity?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('recreation.activities.update', activity.id));
        else post(route('recreation.activities.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Activity' : 'Add Activity'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Activity' : 'Add New Activity'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Activity Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Category" value={data.category} onChange={(e) => setData('category', e.target.value)} />
                            <Input label="Location" value={data.location} onChange={(e) => setData('location', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <Input label="Duration (mins)" type="number" value={data.duration} onChange={(e) => setData('duration', e.target.value)} />
                            <Input label="Price (₹)" type="number" value={data.price} onChange={(e) => setData('price', e.target.value)} />
                            <Input label="Max Capacity" type="number" value={data.capacity} onChange={(e) => setData('capacity', e.target.value)} />
                            <Input label="Min Age" type="number" value={data.min_age} onChange={(e) => setData('min_age', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
