import { router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ departments = [] }) {
    const handleDelete = async (id, name) => {
        const confirmed = await confirmDelete({
            title: 'Delete Department?',
            text: `Delete "${name}"? This cannot be undone.`,
        });
        if (confirmed) router.delete(route('hr.departments.destroy', id));
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/hr/departments/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Employees', accessor: 'employees_count', cell: (row) => `${row.employees_count || 0} employees` },
        { header: 'Active', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active ? 'active' : 'inactive'} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/hr/departments/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id, row.name)}>
                    <svg className="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Departments">
            <PageHeader title="Departments" description="Manage departments" actions={<Link href="/hr/departments/create"><Button>+ Add Department</Button></Link>} />
            <DataTable columns={columns} data={departments} />
        </AuthenticatedLayout>
    );
}
