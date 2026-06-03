import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function InvoicesTable({ invoices = [], onDelete }) {
    const columns = [
        { header: 'Invoice #', accessor: 'number', sortable: true, cell: (row) => (
            <Link href={`/accounting/invoices/${row.id}`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.number || `#${row.id}`}
            </Link>
        )},
        { header: 'Customer', accessor: 'customer_name', sortable: true },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date || row.created_at, 'short') },
        { header: 'Due Date', accessor: 'due_date', cell: (row) => row.due_date ? formatDate(row.due_date, 'short') : '-' },
        { header: 'Amount', accessor: 'amount', cell: (row) => formatCurrency(row.amount || row.total) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/accounting/invoices/${row.id}`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </Link>
                <Link href={`/accounting/invoices/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={invoices} searchPlaceholder="Search invoices..." />;
}
