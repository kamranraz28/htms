import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import PosOrdersTable from '@/Components/Tables/PosOrdersTable';

export default function Index({ orders = [] }) {
    return (
        <AuthenticatedLayout header="POS Orders">
            <PageHeader title="POS Orders" description="Point of sale orders" actions={<Link href="/restaurant/pos-orders/create"><Button>+ New Order</Button></Link>} />
            <PosOrdersTable orders={orders} />
        </AuthenticatedLayout>
    );
}
