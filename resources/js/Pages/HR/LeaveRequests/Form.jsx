import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ employees = [] }) {
    const { data, setData, errors, processing, post } = useForm({
        employee_id: '',
        leave_type: 'casual',
        from_date: '',
        to_date: '',
        reason: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('hr.leave-requests.store'));
    };

    return (
        <AuthenticatedLayout header="Apply Leave">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Leave Application</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Employee" options={employees.map((e) => ({ value: e.id, label: e.name }))} value={data.employee_id} onChange={(e) => setData('employee_id', e.target.value)} />
                        <Select label="Leave Type" options={[{ value: 'casual', label: 'Casual Leave' }, { value: 'sick', label: 'Sick Leave' }, { value: 'annual', label: 'Annual Leave' }, { value: 'maternity', label: 'Maternity Leave' }, { value: 'paternity', label: 'Paternity Leave' }, { value: 'other', label: 'Other' }]} value={data.leave_type} onChange={(e) => setData('leave_type', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="From Date" type="date" value={data.from_date} onChange={(e) => setData('from_date', e.target.value)} error={errors.from_date} />
                            <Input label="To Date" type="date" value={data.to_date} onChange={(e) => setData('to_date', e.target.value)} error={errors.to_date} />
                        </div>
                        <Textarea label="Reason" value={data.reason} onChange={(e) => setData('reason', e.target.value)} error={errors.reason} />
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
