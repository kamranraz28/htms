import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import InvoiceForm from '@/Components/Forms/InvoiceForm';

export default function Form({ invoice = null, customers = [] }) {
    return (
        <AuthenticatedLayout header={invoice ? 'Edit Invoice' : 'Generate Invoice'}>
            <InvoiceForm invoice={invoice} customers={customers} />
        </AuthenticatedLayout>
    );
}
