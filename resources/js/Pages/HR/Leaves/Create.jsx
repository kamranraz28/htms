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
        leave_type_id: '',
        start_date: '',
        end_date: '',
        reason: '',
        is_half_day: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('hr.leaves.store'));
    };

    const leaveTypes = [
        { value: 1, label: 'Annual Leave' }, { value: 2, label: 'Sick Leave' },
        { value: 3, label: 'Personal Leave' }, { value: 4, label: 'Maternity Leave' },
        { value: 5, label: 'Paternity Leave' }, { value: 6, label: 'Comp Off' },
    ];

    return (
        <AuthenticatedLayout header="Apply Leave">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Apply for Leave</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Employee" required options={employees.map((e) => ({ value: e.id, label: `${e.name || ''} (${e.employee_code || '#'+e.id})` }))} value={data.employee_id} onChange={(e) => setData('employee_id', e.target.value)} error={errors.employee_id} placeholder="Select employee" />
                        <Select label="Leave Type" required options={leaveTypes} value={data.leave_type_id} onChange={(e) => setData('leave_type_id', e.target.value)} error={errors.leave_type_id} placeholder="Select leave type" />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Date" type="date" required value={data.start_date} onChange={(e) => setData('start_date', e.target.value)} error={errors.start_date} />
                            <Input label="End Date" type="date" required value={data.end_date} onChange={(e) => setData('end_date', e.target.value)} error={errors.end_date} />
                        </div>
                        <label className="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked={data.is_half_day} onChange={(e) => setData('is_half_day', e.target.checked)} className="rounded border-gray-300" />
                            Half Day
                        </label>
                        <Textarea label="Reason" required value={data.reason} onChange={(e) => setData('reason', e.target.value)} error={errors.reason} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Submit</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
