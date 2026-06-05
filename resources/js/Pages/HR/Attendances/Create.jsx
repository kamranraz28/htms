import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Create({ employees = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        employee_id: '',
        date: '',
        check_in: '',
        check_out: '',
        status: 'present',
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('hr.attendances.store'));
    };

    return (
        <AuthenticatedLayout header="Mark Attendance">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Mark Attendance</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Employee" required options={employees.map((e) => ({ value: e.id, label: `${e.name || ''} (${e.employee_code || '#'+e.id})` }))} value={data.employee_id} onChange={(e) => setData('employee_id', e.target.value)} error={errors.employee_id} placeholder="Select employee" />
                        <Input label="Date" type="date" required value={data.date} onChange={(e) => setData('date', e.target.value)} error={errors.date} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Check In" type="time" required value={data.check_in} onChange={(e) => setData('check_in', e.target.value)} error={errors.check_in} />
                            <Input label="Check Out" type="time" value={data.check_out} onChange={(e) => setData('check_out', e.target.value)} error={errors.check_out} />
                        </div>
                        <Select label="Status" options={[
                            { value: 'present', label: 'Present' }, { value: 'absent', label: 'Absent' },
                            { value: 'late', label: 'Late' }, { value: 'half_day', label: 'Half Day' },
                            { value: 'holiday', label: 'Holiday' }, { value: 'leave', label: 'On Leave' },
                        ]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Save</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
