import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ tables = [] }) {
    const columns = [
        { header: 'Table #', accessor: 'number', sortable: true, cell: (row) => (
            <Link href={`/restaurant/tables/${row.id}/edit`} className="text-amber-600 font-medium">Table {row.number}</Link>
        )},
        { header: 'Capacity', accessor: 'capacity' },
        { header: 'Outlet', accessor: 'outlet_name', cell: (row) => row.outlet?.name || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'available'} /> },
    ];

    return (
        <AuthenticatedLayout header="Restaurant Tables">
            <PageHeader title="Tables" description="Manage restaurant tables" actions={<Link href="/restaurant/tables/create"><Button>+ Add Table</Button></Link>} />
            <DataTable columns={columns} data={tables} />
        </AuthenticatedLayout>
    );
}
