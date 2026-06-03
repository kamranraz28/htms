import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ requisitions = [] }) {
    const columns = [
        { header: 'PR #', accessor: 'pr_number', cell: (row) => (
            <Link href={`/inventory/purchase-requisitions/${row.id}/edit`} className="text-amber-600 font-medium">{row.pr_number || `#${row.id}`}</Link>
        )},
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Requested By', accessor: 'requested_by_name' },
        { header: 'Total', accessor: 'total', cell: (row) => formatCurrency(row.total || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'draft'} /> },
    ];

    return (
        <AuthenticatedLayout header="Purchase Requisitions">
            <PageHeader title="Purchase Requisitions" description="Request new inventory purchases" actions={<Link href="/inventory/purchase-requisitions/create"><Button>+ New PR</Button></Link>} />
            <DataTable columns={columns} data={requisitions} />
        </AuthenticatedLayout>
    );
}
