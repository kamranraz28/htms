import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ bookings = [] }) {
    const columns = [
        { header: 'Event', accessor: 'event_name', sortable: true },
        { header: 'Hall', accessor: 'hall_name', cell: (row) => row.hall?.name || '-' },
        { header: 'Date', accessor: 'event_date', cell: (row) => formatDate(row.event_date, 'short') },
        { header: 'Guest Count', accessor: 'guest_count' },
        { header: 'Amount', accessor: 'total_amount', cell: (row) => formatCurrency(row.total_amount) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Event Bookings">
            <PageHeader title="Event Bookings" description="Manage banquet event bookings" actions={<Link href="/banquet/event-bookings/create"><Button>+ New Booking</Button></Link>} />
            <DataTable columns={columns} data={bookings} />
        </AuthenticatedLayout>
    );
}
