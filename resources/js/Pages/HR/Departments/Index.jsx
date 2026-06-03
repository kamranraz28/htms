import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ departments = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/hr/departments/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Employees', accessor: 'employees_count', cell: (row) => `${row.employees_count || 0} employees` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'active'} /> },
    ];

    return (
        <AuthenticatedLayout header="Departments">
            <PageHeader title="Departments" description="Manage departments" actions={<Link href="/hr/departments/create"><Button>+ Add Department</Button></Link>} />
            <DataTable columns={columns} data={departments} />
        </AuthenticatedLayout>
    );
}
