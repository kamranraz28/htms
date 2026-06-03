import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';

export default function Form({ ratePlan = null, roomTypes = [] }) {
    const isEdit = !!ratePlan;
    const { data, setData, errors, processing, post, put } = useForm({
        name: ratePlan?.name || '',
        room_type_id: ratePlan?.room_type_id || '',
        rate: ratePlan?.rate || 0,
        season: ratePlan?.season || 'regular',
        start_date: ratePlan?.start_date || '',
        end_date: ratePlan?.end_date || '',
        min_nights: ratePlan?.min_nights || 1,
        max_guests: ratePlan?.max_guests || 2,
        status: ratePlan?.status || 'active',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('pms.rate-plans.update', ratePlan.id));
        else post(route('pms.rate-plans.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Rate Plan' : 'Add Rate Plan'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Rate Plan' : 'New Rate Plan'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Plan Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                            <Select label="Room Type" options={roomTypes.map((rt) => ({ value: rt.id, label: rt.name }))} value={data.room_type_id} onChange={(e) => setData('room_type_id', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Rate (₹)" type="number" value={data.rate} onChange={(e) => setData('rate', e.target.value)} error={errors.rate} />
                            <Input label="Min Nights" type="number" value={data.min_nights} onChange={(e) => setData('min_nights', e.target.value)} />
                            <Input label="Max Guests" type="number" value={data.max_guests} onChange={(e) => setData('max_guests', e.target.value)} />
                        </div>
                        <Select label="Season" options={[{ value: 'regular', label: 'Regular' }, { value: 'peak', label: 'Peak' }, { value: 'off_peak', label: 'Off-peak' }, { value: 'festival', label: 'Festival' }, { value: 'weekend', label: 'Weekend' }]} value={data.season} onChange={(e) => setData('season', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Date" type="date" value={data.start_date} onChange={(e) => setData('start_date', e.target.value)} />
                            <Input label="End Date" type="date" value={data.end_date} onChange={(e) => setData('end_date', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
