import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function EmployeeForm({ employee = null, departments = [], designations = [], onSubmit }) {
    const isEdit = !!employee;
    const { data, setData, errors, processing, post, put } = useForm({
        name: employee?.name || '',
        employee_code: employee?.employee_code || '',
        department_id: employee?.department_id || '',
        designation_id: employee?.designation_id || '',
        email: employee?.email || '',
        phone: employee?.phone || '',
        alternate_phone: employee?.alternate_phone || '',
        gender: employee?.gender || '',
        date_of_birth: employee?.date_of_birth || '',
        joining_date: employee?.joining_date || '',
        employment_type: employee?.employment_type || 'permanent',
        salary: employee?.salary || 0,
        address: employee?.address || '',
        city: employee?.city || '',
        state: employee?.state || '',
        zip: employee?.zip || '',
        emergency_contact: employee?.emergency_contact || '',
        emergency_phone: employee?.emergency_phone || '',
        status: employee?.status || 'active',
        notes: employee?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('hr.employees.update', employee.id));
        } else {
            post(route('hr.employees.store'));
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Edit Employee' : 'Add New Employee'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Full Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Employee Code" value={data.employee_code} onChange={(e) => setData('employee_code', e.target.value)} />
                        <Select label="Gender" options={[{ value: 'male', label: 'Male' }, { value: 'female', label: 'Female' }, { value: 'other', label: 'Other' }]} value={data.gender} onChange={(e) => setData('gender', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        <Input label="Phone" value={data.phone} onChange={(e) => setData('phone', e.target.value)} error={errors.phone} />
                        <Input label="Alternate Phone" value={data.alternate_phone} onChange={(e) => setData('alternate_phone', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Select label="Department" options={departments.map((d) => ({ value: d.id, label: d.name }))} value={data.department_id} onChange={(e) => setData('department_id', e.target.value)} error={errors.department_id} placeholder="Select department" />
                        <Select label="Designation" options={designations.map((d) => ({ value: d.id, label: d.name }))} value={data.designation_id} onChange={(e) => setData('designation_id', e.target.value)} placeholder="Select designation" />
                        <Select label="Employment Type" options={[{ value: 'permanent', label: 'Permanent' }, { value: 'contract', label: 'Contract' }, { value: 'probation', label: 'Probation' }, { value: 'intern', label: 'Intern' }]} value={data.employment_type} onChange={(e) => setData('employment_type', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Date of Birth" type="date" value={data.date_of_birth} onChange={(e) => setData('date_of_birth', e.target.value)} />
                        <Input label="Joining Date" type="date" value={data.joining_date} onChange={(e) => setData('joining_date', e.target.value)} error={errors.joining_date} />
                        <Input label="Salary" type="number" step="0.01" value={data.salary} onChange={(e) => setData('salary', e.target.value)} />
                    </div>

                    <Textarea label="Address" value={data.address} onChange={(e) => setData('address', e.target.value)} />
                    <div className="grid gap-4 sm:grid-cols-3">
                        <Input label="City" value={data.city} onChange={(e) => setData('city', e.target.value)} />
                        <Input label="State" value={data.state} onChange={(e) => setData('state', e.target.value)} />
                        <Input label="ZIP Code" value={data.zip} onChange={(e) => setData('zip', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Input label="Emergency Contact Person" value={data.emergency_contact} onChange={(e) => setData('emergency_contact', e.target.value)} />
                        <Input label="Emergency Phone" value={data.emergency_phone} onChange={(e) => setData('emergency_phone', e.target.value)} />
                    </div>

                    <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Employee' : 'Create Employee'}</Button>
                </div>
            </Card>
        </form>
    );
}
