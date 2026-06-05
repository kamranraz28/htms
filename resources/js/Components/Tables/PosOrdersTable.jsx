import { router } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';
import Swal from 'sweetalert2';

export default function PosOrdersTable({ orders = [] }) {
    const handlePay = async (row) => {
        const result = await Swal.fire({
            title: 'Confirm Payment',
            text: `Mark order ${row.order_number || `#${row.id}`} (${formatCurrency(row.grand_total || row.total)}) as paid?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, mark as paid',
            cancelButtonText: 'Cancel',
        });
        if (result.isConfirmed) {
            router.post(`/restaurant/pos-orders/${row.id}/mark-paid`);
        }
    };

    const columns = [
        { header: 'Order #', accessor: 'order_number', sortable: true, cell: (row) => (
            <Link href={`/restaurant/pos-orders/${row.id}`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.order_number || `#${row.id}`}
            </Link>
        )},
        { header: 'Outlet', accessor: 'outlet', cell: (row) => row.outlet?.name || row.outlet_name || '-' },
        { header: 'Table', accessor: 'table_number', cell: (row) => row.table?.table_number || row.table_number || 'Takeaway' },
        { header: 'Items', accessor: 'item_count', cell: (row) => row.pos_order_items?.length || row.item_count || 0 },
        { header: 'Total', accessor: 'total', cell: (row) => formatCurrency(row.total_amount || row.grand_total || row.total) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Payment', accessor: 'payment_status', cell: (row) => <StatusBadge status={row.payment_status || 'unpaid'} /> },
        { header: 'Time', accessor: 'created_at', cell: (row) => formatDate(row.created_at) },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                {(!row.payment_status || row.payment_status === 'pending') && (
                    <Button variant="outline" size="sm" onClick={() => handlePay(row)}>Pay</Button>
                )}
                <a href={`/restaurant/pos-orders/${row.id}/voucher`} target="_blank">
                    <Button variant="outline" size="sm">Voucher</Button>
                </a>
                <Link href={`/restaurant/pos-orders/${row.id}`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={orders} searchPlaceholder="Search orders..." />;
}
