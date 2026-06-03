import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import InventoryTable from '@/Components/Tables/InventoryTable';

export default function Index({ items = [] }) {
    return (
        <AuthenticatedLayout header="Inventory Items">
            <PageHeader title="Items" description="Manage inventory items" actions={<Link href="/inventory/items/create"><Button>+ Add Item</Button></Link>} />
            <InventoryTable items={items} />
        </AuthenticatedLayout>
    );
}
