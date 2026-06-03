import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import RoomForm from '@/Components/Forms/RoomForm';

export default function Form({ room = null, roomTypes = [], floors = [], buildings = [] }) {
    return (
        <AuthenticatedLayout header={room ? 'Edit Room' : 'Add Room'}>
            <RoomForm room={room} roomTypes={roomTypes} floors={floors} buildings={buildings} />
        </AuthenticatedLayout>
    );
}
