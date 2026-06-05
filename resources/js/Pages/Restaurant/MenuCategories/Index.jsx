import { router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ categories = [] }) {
    const handleDelete = async (category) => {
        const confirmed = await confirmDelete({
            title: 'Delete Category?',
            text: `Delete "${category.name}"? This cannot be undone.`,
        });
        if (confirmed) router.delete(route('restaurant.menu-categories.destroy', category.id));
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/menu-categories/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Outlet', accessor: 'outlet_id', cell: (row) => row.outlet?.name || 'All' },
        { header: 'Items', accessor: 'menu_items_count', cell: (row) => `${row.menu_items_count || 0} items` },
        { header: 'Sort Order', accessor: 'sort_order' },
        { header: 'Status', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active} /> },
        {
            header: 'Actions', accessor: 'id', className: 'w-32',
            cell: (row) => (
                <div className="flex gap-2">
                    <Link href={`/restaurant/menu-categories/${row.id}/edit`}>
                        <Button variant="outline" size="sm">Edit</Button>
                    </Link>
                    <Button variant="destructive" size="sm" onClick={() => handleDelete(row)}>Delete</Button>
                </div>
            ),
        },
    ];

    return (
        <AuthenticatedLayout header="Menu Categories">
            <PageHeader title="Menu Categories" description="Organize menu items" actions={<Link href="/restaurant/menu-categories/create"><Button>+ Add Category</Button></Link>} />
            <DataTable columns={columns} data={categories} />
        </AuthenticatedLayout>
    );
}
