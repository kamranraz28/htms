import { router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { formatCurrency } from '@/Lib/utils';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ items = [] }) {
    const handleDelete = async (item) => {
        const confirmed = await confirmDelete({
            title: 'Delete Menu Item?',
            text: `Delete "${item.name}"? This cannot be undone.`,
        });
        if (confirmed) router.delete(route('restaurant.menu-items.destroy', item.id));
    };

    const columns = [
        { header: 'Item', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/menu-items/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Category', accessor: 'menu_category_id', cell: (row) => row.menu_category?.name || '-' },
        { header: 'Price', accessor: 'price', cell: (row) => formatCurrency(row.price) },
        { header: 'Veg', accessor: 'is_vegetarian', cell: (row) => row.is_vegetarian ? <Badge variant="success">Veg</Badge> : <Badge variant="destructive">Non-Veg</Badge> },
        { header: 'Status', accessor: 'is_available', cell: (row) => row.is_available ? <Badge variant="success">Available</Badge> : <Badge variant="secondary">Not Available</Badge> },
        {
            header: 'Actions', accessor: 'id', className: 'w-32',
            cell: (row) => (
                <div className="flex gap-2">
                    <Link href={`/restaurant/menu-items/${row.id}/edit`}>
                        <Button variant="outline" size="sm">Edit</Button>
                    </Link>
                    <Button variant="destructive" size="sm" onClick={() => handleDelete(row)}>Delete</Button>
                </div>
            ),
        },
    ];

    return (
        <AuthenticatedLayout header="Menu Items">
            <PageHeader title="Menu Items" description="Manage restaurant menu" actions={<Link href="/restaurant/menu-items/create"><Button>+ Add Item</Button></Link>} />
            <DataTable columns={columns} data={items} />
        </AuthenticatedLayout>
    );
}
