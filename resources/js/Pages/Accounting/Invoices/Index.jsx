import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import InvoicesTable from '@/Components/Tables/InvoicesTable';

export default function Index({ invoices = [] }) {
    return (
        <AuthenticatedLayout header="Invoice Management">
            <PageHeader title="Invoices" description="Manage all invoices" actions={<Link href="/accounting/invoices/create"><Button>+ Generate Invoice</Button></Link>} />
            <InvoicesTable invoices={invoices} />
        </AuthenticatedLayout>
    );
}
