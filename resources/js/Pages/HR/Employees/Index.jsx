import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import EmployeesTable from '@/Components/Tables/EmployeesTable';

export default function Index({ employees = [] }) {
    return (
        <AuthenticatedLayout header="Employees">
            <PageHeader title="Employees" description="Manage all employees" actions={<Link href="/hr/employees/create"><Button>+ Add Employee</Button></Link>} />
            <EmployeesTable employees={employees} />
        </AuthenticatedLayout>
    );
}
