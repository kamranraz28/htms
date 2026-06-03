import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ warehouses = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Location', accessor: 'location' },
        { header: 'Items', accessor: 'items_count', cell: (row) => `${row.items_count || 0} items` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Warehouses">
            <PageHeader title="Warehouses" description="Manage storage locations" actions={<Button>+ Add Warehouse</Button>} />
            <DataTable columns={columns} data={warehouses} />
        </AuthenticatedLayout>
    );
}
