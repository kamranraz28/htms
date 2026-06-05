import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';

export default function Edit({ assignment, shifts = [], employees = [] }) {
    const { data, setData, errors, processing, put } = useForm({
        shift_id: assignment?.shift_id || '',
        employee_id: assignment?.employee_id || '',
        start_date: assignment?.start_date || '',
        end_date: assignment?.end_date || '',
        is_recurring: assignment?.is_recurring || false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('hr.shift-assignments.update', assignment.id));
    };

    return (
        <AuthenticatedLayout header="Edit Shift Assignment">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Edit Shift Assignment</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Employee" required options={employees.map((e) => ({ value: e.id, label: `${e.name || ''} (${e.employee_code || '#'+e.id})` }))} value={data.employee_id} onChange={(e) => setData('employee_id', e.target.value)} error={errors.employee_id} placeholder="Select employee" />
                        <Select label="Shift" required options={shifts.map((s) => ({ value: s.id, label: s.name }))} value={data.shift_id} onChange={(e) => setData('shift_id', e.target.value)} error={errors.shift_id} placeholder="Select shift" />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Date" type="date" required value={data.start_date} onChange={(e) => setData('start_date', e.target.value)} error={errors.start_date} />
                            <Input label="End Date" type="date" value={data.end_date} onChange={(e) => setData('end_date', e.target.value)} />
                        </div>
                        <label className="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked={data.is_recurring} onChange={(e) => setData('is_recurring', e.target.checked)} className="rounded border-gray-300" />
                            Recurring
                        </label>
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
