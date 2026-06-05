import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ designations = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/hr/designations/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Grade', accessor: 'grade', cell: (row) => row.grade || '-' },
        { header: 'Department', accessor: 'department', cell: (row) => row.department?.name || '-' },
        { header: 'Active', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active ? 'active' : 'inactive'} /> },
    ];

    return (
        <AuthenticatedLayout header="Designations">
            <PageHeader title="Designations" description="Manage job designations" actions={<Link href="/hr/designations/create"><Button>+ Add Designation</Button></Link>} />
            <DataTable columns={columns} data={designations} searchPlaceholder="Search designations..." />
        </AuthenticatedLayout>
    );
}
