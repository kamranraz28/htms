import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import GuestsTable from '@/Components/Tables/GuestsTable';

export default function Index({ guests = [] }) {
    return (
        <AuthenticatedLayout header="Guest Management">
            <PageHeader title="Guests" description="Manage all guests" actions={<Link href="/pms/guests/create"><Button>+ Add Guest</Button></Link>} />
            <GuestsTable guests={guests} />
        </AuthenticatedLayout>
    );
}
