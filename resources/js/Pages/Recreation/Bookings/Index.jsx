import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ bookings = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || row.guest_name || '-' },
        { header: 'Activity', accessor: 'activity_name', cell: (row) => row.activity?.name || '-' },
        { header: 'Date', accessor: 'booking_date', cell: (row) => formatDate(row.booking_date, 'short') },
        { header: 'Guests', accessor: 'guest_count' },
        { header: 'Amount', accessor: 'total_amount', cell: (row) => formatCurrency(row.total_amount || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
    ];

    return (
        <AuthenticatedLayout header="Recreation Bookings">
            <PageHeader title="Bookings" description="Manage activity bookings" actions={<Button>+ New Booking</Button>} />
            <DataTable columns={columns} data={bookings} />
        </AuthenticatedLayout>
    );
}
