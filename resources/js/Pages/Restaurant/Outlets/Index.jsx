import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ outlets = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/outlets/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Type', accessor: 'type' },
        { header: 'Capacity', accessor: 'capacity' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Outlets">
            <PageHeader title="Outlets" description="Manage restaurant outlets" actions={<Link href="/restaurant/outlets/create"><Button>+ Add Outlet</Button></Link>} />
            <DataTable columns={columns} data={outlets} />
        </AuthenticatedLayout>
    );
}
