import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import GuestForm from '@/Components/Forms/GuestForm';

export default function Form({ guest = null }) {
    return (
        <AuthenticatedLayout header={guest ? 'Edit Guest' : 'Add Guest'}>
            <GuestForm guest={guest} />
        </AuthenticatedLayout>
    );
}
