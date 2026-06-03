import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatTime } from '@/Lib/utils';

export default function Index({ reservations = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', sortable: true },
        { header: 'Table', accessor: 'table_number', cell: (row) => `Table ${row.table?.number || row.table_number}` },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Time', accessor: 'time', cell: (row) => formatTime(row.time || row.date) },
        { header: 'Guests', accessor: 'guest_count' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Table Reservations">
            <PageHeader title="Table Reservations" description="Manage restaurant table bookings" actions={<Link href="/restaurant/table-reservations/create"><Button>+ New Reservation</Button></Link>} />
            <DataTable columns={columns} data={reservations} />
        </AuthenticatedLayout>
    );
}
