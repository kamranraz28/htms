import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import RoomsTable from '@/Components/Tables/RoomsTable';

export default function Index({ rooms = [] }) {
    return (
        <AuthenticatedLayout header="Room Management">
            <PageHeader
                title="Rooms"
                description="Manage all rooms across properties"
                actions={<Link href="/pms/rooms/create"><Button>+ Add Room</Button></Link>}
            />
            <RoomsTable rooms={rooms} />
        </AuthenticatedLayout>
    );
}
