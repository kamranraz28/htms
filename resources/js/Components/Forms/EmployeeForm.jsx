import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';
import { useState } from 'react';

export default function EmployeeForm({ employee = null, departments = [], designations = [], properties = [], onSubmit }) {
    const isEdit = !!employee;
    const nameParts = employee?.name?.split(' ') || [];
    const [filteredDesignations, setFilteredDesignations] = useState(
        employee?.department_id ? designations.filter((d) => d.department_id === employee.department_id) : designations
    );

    const { data, setData, errors, processing, post, put } = useForm({
        property_id: employee?.property_id || (properties[0]?.id || ''),
        department_id: employee?.department_id || '',
        designation_id: employee?.designation_id || '',
        employee_code: employee?.employee_code || '',
        first_name: employee?.first_name || nameParts[0] || '',
        last_name: employee?.last_name || nameParts.slice(1).join(' ') || '',
        email: employee?.email || '',
        phone: employee?.phone || '',
        alternate_phone: employee?.alternate_phone || '',
        gender: employee?.gender || '',
        date_of_birth: employee?.date_of_birth || '',
        joining_date: employee?.joining_date || '',
        employment_type: employee?.employment_type || 'permanent',
        employment_status: employee?.employment_status || 'active',
        basic_salary: employee?.basic_salary || '',
        present_address: employee?.present_address || '',
        city: employee?.city || '',
        state: employee?.state || '',
        zip: employee?.zip || '',
        emergency_contact_name: employee?.emergency_contact_name || '',
        emergency_contact_phone: employee?.emergency_contact_phone || '',
    });

    const handleDepartmentChange = (e) => {
        const deptId = e.target.value;
        setData('department_id', deptId);
        setData('designation_id', '');
        setFilteredDesignations(deptId ? designations.filter((d) => d.department_id == deptId) : designations);
    };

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
                        <Input label="First Name" required value={data.first_name} onChange={(e) => setData('first_name', e.target.value)} error={errors.first_name} />
                        <Input label="Last Name" value={data.last_name} onChange={(e) => setData('last_name', e.target.value)} error={errors.last_name} />
                        <Input label="Employee Code" value={data.employee_code} onChange={(e) => setData('employee_code', e.target.value)} error={errors.employee_code} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        <Input label="Phone" value={data.phone} onChange={(e) => setData('phone', e.target.value)} error={errors.phone} />
                        <Input label="Alternate Phone" value={data.alternate_phone} onChange={(e) => setData('alternate_phone', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Select label="Gender" options={[{ value: 'male', label: 'Male' }, { value: 'female', label: 'Female' }, { value: 'other', label: 'Other' }]} value={data.gender} onChange={(e) => setData('gender', e.target.value)} error={errors.gender} />
                        <Input label="Date of Birth" type="date" value={data.date_of_birth} onChange={(e) => setData('date_of_birth', e.target.value)} error={errors.date_of_birth} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Select label="Department" required options={departments.map((d) => ({ value: d.id, label: d.name }))} value={data.department_id} onChange={handleDepartmentChange} error={errors.department_id} placeholder="Select department" />
                        <Select label="Designation" options={filteredDesignations.map((d) => ({ value: d.id, label: d.name }))} value={data.designation_id} onChange={(e) => setData('designation_id', e.target.value)} error={errors.designation_id} placeholder="Select designation" />
                        <Select label="Employment Type" options={[
                            { value: 'permanent', label: 'Permanent' }, { value: 'contract', label: 'Contract' },
                            { value: 'probation', label: 'Probation' }, { value: 'intern', label: 'Intern' },
                            { value: 'temporary', label: 'Temporary' },
                        ]} value={data.employment_type} onChange={(e) => setData('employment_type', e.target.value)} error={errors.employment_type} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Joining Date" type="date" required value={data.joining_date} onChange={(e) => setData('joining_date', e.target.value)} error={errors.joining_date} />
                        <Input label="Basic Salary" type="number" step="0.01" value={data.basic_salary} onChange={(e) => setData('basic_salary', e.target.value)} error={errors.basic_salary} />
                        <Select label="Employment Status" options={[
                            { value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' },
                            { value: 'terminated', label: 'Terminated' }, { value: 'resigned', label: 'Resigned' },
                            { value: 'suspended', label: 'Suspended' },
                        ]} value={data.employment_status} onChange={(e) => setData('employment_status', e.target.value)} error={errors.employment_status} />
                    </div>

                    <Textarea label="Present Address" value={data.present_address} onChange={(e) => setData('present_address', e.target.value)} />
                    <div className="grid gap-4 sm:grid-cols-3">
                        <Input label="City" value={data.city} onChange={(e) => setData('city', e.target.value)} />
                        <Input label="State" value={data.state} onChange={(e) => setData('state', e.target.value)} />
                        <Input label="ZIP Code" value={data.zip} onChange={(e) => setData('zip', e.target.value)} />
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2">
                        <Input label="Emergency Contact Person" value={data.emergency_contact_name} onChange={(e) => setData('emergency_contact_name', e.target.value)} />
                        <Input label="Emergency Phone" value={data.emergency_contact_phone} onChange={(e) => setData('emergency_contact_phone', e.target.value)} />
                    </div>
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Employee' : 'Create Employee'}</Button>
                </div>
            </Card>
        </form>
    );
}
