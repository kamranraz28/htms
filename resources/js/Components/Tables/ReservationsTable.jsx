import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function ReservationsTable({ reservations = [], onDelete }) {
    const columns = [
        { header: 'Ref #', accessor: 'reference', sortable: true, cell: (row) => (
            <Link href={`/pms/reservations/${row.id}`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.reference || `#${row.id}`}
            </Link>
        )},
        { header: 'Guest', accessor: 'guest_name', sortable: true, cell: (row) => row.guest?.name || row.guest_name || '-' },
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || row.room_number || '-' },
        { header: 'Check-in', accessor: 'check_in', cell: (row) => formatDate(row.check_in, 'short') },
        { header: 'Check-out', accessor: 'check_out', cell: (row) => formatDate(row.check_out, 'short') },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        { header: 'Total', accessor: 'total', cell: (row) => formatCurrency(row.total) },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/pms/reservations/${row.id}`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </Link>
                <Link href={`/pms/reservations/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={reservations} searchPlaceholder="Search reservations..." />;
}
