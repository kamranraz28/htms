import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ campaigns = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/crm/campaigns/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Type', accessor: 'type' },
        { header: 'Start', accessor: 'start_date', cell: (row) => formatDate(row.start_date, 'short') },
        { header: 'End', accessor: 'end_date', cell: (row) => formatDate(row.end_date, 'short') },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Campaigns">
            <PageHeader title="Campaigns" description="Manage marketing campaigns" actions={<Link href="/crm/campaigns/create"><Button>+ Create Campaign</Button></Link>} />
            <DataTable columns={columns} data={campaigns} />
        </AuthenticatedLayout>
    );
}
