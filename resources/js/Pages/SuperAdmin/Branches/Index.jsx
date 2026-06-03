import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ branches = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/admin/branches/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Property', accessor: 'property_name', cell: (row) => row.property?.name || '-' },
        { header: 'Location', accessor: 'location' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Branch Management">
            <PageHeader title="Branches" description="Manage property branches" actions={<Link href="/admin/branches/create"><Button>+ Add Branch</Button></Link>} />
            <DataTable columns={columns} data={branches} />
        </AuthenticatedLayout>
    );
}

