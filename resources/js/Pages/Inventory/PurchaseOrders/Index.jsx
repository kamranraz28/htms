import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ orders = [] }) {
    const columns = [
        { header: 'PO #', accessor: 'po_number', cell: (row) => (
            <Link href={`/inventory/purchase-orders/${row.id}`} className="text-amber-600 font-medium">{row.po_number || `#${row.id}`}</Link>
        )},
        { header: 'Vendor', accessor: 'vendor_name', cell: (row) => row.vendor?.name || '-' },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Total', accessor: 'total', cell: (row) => formatCurrency(row.total || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'draft'} /> },
    ];

    return (
        <AuthenticatedLayout header="Purchase Orders">
            <PageHeader title="Purchase Orders" description="Manage orders to vendors" actions={<Link href="/inventory/purchase-orders/create"><Button>+ New PO</Button></Link>} />
            <DataTable columns={columns} data={orders} />
        </AuthenticatedLayout>
    );
}
