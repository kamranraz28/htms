import { Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ centers = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Code', accessor: 'code' },
        { header: 'Status', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active ? 'active' : 'inactive'} /> },
    ];

    return (
        <AuthenticatedLayout header="Cost Centers">
            <PageHeader title="Cost Centers" description="Manage cost centers" actions={<Link href={route('accounting.cost-centers.create')}><Button>+ Add Center</Button></Link>} />
            <DataTable columns={columns} data={centers} />
        </AuthenticatedLayout>
    );
}
