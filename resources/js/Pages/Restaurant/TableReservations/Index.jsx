import { router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';
import { confirmDelete } from '@/Lib/confirmDelete';

function formatTime(time) {
    if (!time) return '—';
    return time.substring(0, 5);
}

function formatGuestName(guest) {
    if (!guest) return '—';
    return [guest.first_name, guest.last_name].filter(Boolean).join(' ');
}

export default function Index({ reservations = [] }) {
    const handleDelete = async (reservation) => {
        const confirmed = await confirmDelete({
            title: 'Delete Reservation?',
            text: `Delete reservation for "${formatGuestName(reservation.guest)}"? This cannot be undone.`,
        });
        if (confirmed) router.delete(route('restaurant.table-reservations.destroy', reservation.id));
    };

    const columns = [
        { header: 'Guest', accessor: 'guest_name', sortable: true, cell: (row) => formatGuestName(row.guest) },
        { header: 'Phone', accessor: 'phone', cell: (row) => row.guest?.phone || '—' },
        { header: 'Email', accessor: 'email', cell: (row) => row.guest?.email || '—' },
        { header: 'Table', accessor: 'table_number', cell: (row) => row.table ? `Table ${row.table.table_number}` : '—' },
        { header: 'Date', accessor: 'reservation_date', cell: (row) => formatDate(row.reservation_date, 'short') },
        { header: 'Time', accessor: 'reservation_time', cell: (row) => formatTime(row.reservation_time) },
        { header: 'Guests', accessor: 'guests_count', cell: (row) => row.guests_count ?? '—' },
        { header: 'Special Requests', accessor: 'special_requests', cell: (row) => row.special_requests || '—' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        {
            header: 'Actions', accessor: 'id', className: 'w-32',
            cell: (row) => (
                <div className="flex gap-2">
                    <Link href={`/restaurant/table-reservations/${row.id}/edit`}>
                        <Button variant="outline" size="sm">Edit</Button>
                    </Link>
                    <Button variant="destructive" size="sm" onClick={() => handleDelete(row)}>Delete</Button>
                </div>
            ),
        },
    ];

    return (
        <AuthenticatedLayout header="Table Reservations">
            <PageHeader title="Table Reservations" description="Manage restaurant table bookings" actions={<Link href="/restaurant/table-reservations/create"><Button>+ New Reservation</Button></Link>} />
            <DataTable columns={columns} data={reservations} />
        </AuthenticatedLayout>
    );
}
