import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import ReservationsTable from '@/Components/Tables/ReservationsTable';

export default function Index({ reservations = [] }) {
    return (
        <AuthenticatedLayout header="Reservations">
            <PageHeader title="Reservations" description="Manage all bookings" actions={<Link href="/pms/reservations/create"><Button>+ New Reservation</Button></Link>} />
            <ReservationsTable reservations={reservations} />
        </AuthenticatedLayout>
    );
}
