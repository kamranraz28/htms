import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';

export default function Index({ categories = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/menu-categories/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Items', accessor: 'items_count', cell: (row) => `${row.items_count || 0} items` },
        { header: 'Sort Order', accessor: 'sort_order' },
    ];

    return (
        <AuthenticatedLayout header="Menu Categories">
            <PageHeader title="Menu Categories" description="Organize menu items" actions={<Link href="/restaurant/menu-categories/create"><Button>+ Add Category</Button></Link>} />
            <DataTable columns={columns} data={categories} />
        </AuthenticatedLayout>
    );
}
