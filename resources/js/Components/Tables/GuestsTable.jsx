import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate } from '@/Lib/utils';

export default function GuestsTable({ guests = [], onDelete }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/pms/guests/${row.id}`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.name}
            </Link>
        )},
        { header: 'Email', accessor: 'email', sortable: true },
        { header: 'Phone', accessor: 'phone' },
        { header: 'ID Type', accessor: 'id_type' },
        { header: 'ID Number', accessor: 'id_number' },
        { header: 'Status', accessor: 'status', cell: (row) => (
            <Badge variant={row.status === 'active' ? 'success' : 'secondary'}>{row.status}</Badge>
        )},
        { header: 'Last Stay', accessor: 'last_stay', cell: (row) => row.last_stay ? formatDate(row.last_stay) : '-' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/pms/guests/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => onDelete?.(row)} className="text-red-500">
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </Button>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={guests} searchPlaceholder="Search guests..." />;
}
