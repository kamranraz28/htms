import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ bookings = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || row.guest_name || '-' },
        { header: 'Vehicle', accessor: 'vehicle_name', cell: (row) => row.vehicle?.name || '-' },
        { header: 'Driver', accessor: 'driver_name', cell: (row) => row.driver?.name || '-' },
        { header: 'Pickup', accessor: 'pickup_datetime', sortable: true, cell: (row) => formatDate(row.pickup_datetime) },
        { header: 'Drop', accessor: 'dropoff_datetime', cell: (row) => formatDate(row.dropoff_datetime) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
    ];

    return (
        <AuthenticatedLayout header="Transport Bookings">
            <PageHeader title="Bookings" description="Manage transport bookings" actions={<Link href="/transport/bookings/create"><Button>+ New Booking</Button></Link>} />
            <DataTable columns={columns} data={bookings} />
        </AuthenticatedLayout>
    );
}
