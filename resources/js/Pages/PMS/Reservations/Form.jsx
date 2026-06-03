import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import ReservationForm from '@/Components/Forms/ReservationForm';

export default function Form({ reservation = null, guests = [], rooms = [], ratePlans = [] }) {
    return (
        <AuthenticatedLayout header={reservation ? 'Edit Reservation' : 'New Reservation'}>
            <ReservationForm reservation={reservation} guests={guests} rooms={rooms} ratePlans={ratePlans} />
        </AuthenticatedLayout>
    );
}
