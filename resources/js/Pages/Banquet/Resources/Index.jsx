import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ resources = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Type', accessor: 'resource_type' },
        { header: 'Quantity', accessor: 'quantity' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Event Resources">
            <PageHeader title="Resources" description="Manage event equipment and resources" actions={<Button>+ Add Resource</Button>} />
            <DataTable columns={columns} data={resources} />
        </AuthenticatedLayout>
    );
}
