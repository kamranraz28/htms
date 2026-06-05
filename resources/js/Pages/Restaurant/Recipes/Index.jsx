import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ recipes = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/recipes/${row.id}`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Menu Item', accessor: 'menu_item_id', sortable: true, cell: (row) => row.menu_item?.name || '-' },
        { header: 'Yield', accessor: 'yield_qty', cell: (row) => `${row.yield_qty} ${row.yield_unit || ''}` },
        { header: 'Total Cost', accessor: 'total_cost', cell: (row) => `$${Number(row.total_cost || 0).toFixed(2)}` },
        { header: 'Cost/Unit', accessor: 'cost_per_unit', cell: (row) => `$${Number(row.cost_per_unit || 0).toFixed(2)}` },
        { header: 'Selling Price', accessor: 'selling_price', cell: (row) => `$${Number(row.selling_price || 0).toFixed(2)}` },
        { header: 'Food Cost %', accessor: 'food_cost_percentage', cell: (row) => `${Number(row.food_cost_percentage || 0).toFixed(1)}%` },
    ];

    return (
        <AuthenticatedLayout header="Recipes">
            <PageHeader title="Recipes" description="Manage menu item recipes and ingredients" actions={<Link href="/restaurant/recipes/create"><Button>+ Add Recipe</Button></Link>} />
            <DataTable columns={columns} data={recipes} />
        </AuthenticatedLayout>
    );
}
