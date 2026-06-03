import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatCurrency } from '@/Lib/utils';

export default function RoomsTable({ rooms = [], onDelete }) {
    const columns = [
        { header: 'Room #', accessor: 'number', sortable: true, cell: (row) => (
            <Link href={`/pms/rooms/${row.id}/edit`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.number}
            </Link>
        )},
        { header: 'Type', accessor: 'room_type', cell: (row) => row.room_type?.name || row.type || '-' },
        { header: 'Floor', accessor: 'floor', cell: (row) => row.floor?.name || row.floor_name || '-' },
        { header: 'Building', accessor: 'building', cell: (row) => row.building?.name || row.building_name || '-' },
        { header: 'Rate', accessor: 'rate', cell: (row) => formatCurrency(row.rate || row.base_price) },
        { header: 'Capacity', accessor: 'capacity', cell: (row) => `${row.capacity || row.max_guests || 0} guests` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'available'} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/pms/rooms/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={rooms} searchPlaceholder="Search rooms..." />;
}
