import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ grns = [] }) {
    const columns = [
        { header: 'GRN #', accessor: 'grn_number', cell: (row) => (
            <Link href={`/inventory/grn/${row.id}/edit`} className="text-amber-600 font-medium">{row.grn_number || `#${row.id}`}</Link>
        )},
        { header: 'PO #', accessor: 'po_number', cell: (row) => row.purchase_order?.po_number || '-' },
        { header: 'Received Date', accessor: 'received_date', cell: (row) => formatDate(row.received_date, 'short') },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'completed'} /> },
    ];

    return (
        <AuthenticatedLayout header="Goods Received Notes">
            <PageHeader title="GRN" description="Record received goods" actions={<Link href="/inventory/grn/create"><Button>+ New GRN</Button></Link>} />
            <DataTable columns={columns} data={grns} />
        </AuthenticatedLayout>
    );
}
