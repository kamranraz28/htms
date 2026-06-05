import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Edit({ shift, properties = [] }) {
    const { data, setData, errors, processing, put } = useForm({
        property_id: shift?.property_id || (properties[0]?.id || ''),
        name: shift?.name || '',
        start_time: shift?.start_time || '',
        end_time: shift?.end_time || '',
        grace_late_minutes: shift?.grace_late_minutes || 0,
        grace_early_minutes: shift?.grace_early_minutes || 0,
        overtime_rate: shift?.overtime_rate || 0,
        is_active: shift?.is_active ?? true,
        description: shift?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('hr.shifts.update', shift.id));
    };

    return (
        <AuthenticatedLayout header="Edit Shift">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Edit Shift</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        {properties.length > 0 && <Select label="Property" required options={properties.map((p) => ({ value: p.id, label: p.name }))} value={data.property_id} onChange={(e) => setData('property_id', e.target.value)} error={errors.property_id} />}
                        <Input label="Shift Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Time" type="time" required value={data.start_time} onChange={(e) => setData('start_time', e.target.value)} error={errors.start_time} />
                            <Input label="End Time" type="time" required value={data.end_time} onChange={(e) => setData('end_time', e.target.value)} error={errors.end_time} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Input label="Grace Late (min)" type="number" value={data.grace_late_minutes} onChange={(e) => setData('grace_late_minutes', parseInt(e.target.value) || 0)} />
                            <Input label="Grace Early (min)" type="number" value={data.grace_early_minutes} onChange={(e) => setData('grace_early_minutes', parseInt(e.target.value) || 0)} />
                            <Input label="Overtime Rate" type="number" step="0.01" value={data.overtime_rate} onChange={(e) => setData('overtime_rate', parseFloat(e.target.value) || 0)} />
                        </div>
                        <label className="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked={data.is_active} onChange={(e) => setData('is_active', e.target.checked)} className="rounded border-gray-300" />
                            Active
                        </label>
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Update</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
