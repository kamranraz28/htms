import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';

export default function Index({ payments = [] }) {
    const columns = [
        { header: '#', accessor: 'id', sortable: true, className: 'w-16' },
        {
            header: 'Order',
            accessor: 'pos_order_id',
            sortable: true,
            cell: (row) => `#${row.pos_order_id}`,
        },
        {
            header: 'Outlet',
            accessor: 'pos_order_id',
            cell: (row) => row.pos_order?.outlet?.name || '-',
        },
        {
            header: 'Payment Method',
            accessor: 'payment_method',
            sortable: true,
            cell: (row) => <Badge variant="secondary" className="capitalize">{row.payment_method?.replace(/_/g, ' ')}</Badge>,
        },
        {
            header: 'Amount',
            accessor: 'amount',
            sortable: true,
            cell: (row) => `$${Number(row.amount || 0).toFixed(2)}`,
        },
        {
            header: 'Reference',
            accessor: 'payment_reference',
            cell: (row) => row.payment_reference || '-',
        },
        {
            header: 'Date',
            accessor: 'payment_date',
            sortable: true,
            cell: (row) => row.payment_date ? new Date(row.payment_date).toLocaleString() : '-',
        },
        { header: 'Notes', accessor: 'notes', cell: (row) => row.notes || '-' },
    ];

    return (
        <AuthenticatedLayout header="Payments">
            <PageHeader title="Payments" description="View all POS order payments" />
            <DataTable columns={columns} data={payments} />
        </AuthenticatedLayout>
    );
}
