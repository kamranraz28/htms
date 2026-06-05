import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import EmployeeForm from '@/Components/Forms/EmployeeForm';

export default function Form({ employee = null, departments = [], designations = [], properties = [] }) {
    return (
        <AuthenticatedLayout header={employee ? 'Edit Employee' : 'Add Employee'}>
            <EmployeeForm employee={employee} departments={departments} designations={designations} properties={properties} />
        </AuthenticatedLayout>
    );
}
