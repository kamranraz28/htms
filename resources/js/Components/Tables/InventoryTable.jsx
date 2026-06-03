import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatCurrency } from '@/Lib/utils';

export default function InventoryTable({ items = [], onDelete }) {
    const columns = [
        { header: 'Item', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/inventory/items/${row.id}/edit`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.name}
            </Link>
        )},
        { header: 'SKU', accessor: 'sku' },
        { header: 'Category', accessor: 'category', cell: (row) => row.category?.name || row.category_name || '-' },
        { header: 'Unit', accessor: 'unit' },
        { header: 'Stock', accessor: 'stock_quantity', cell: (row) => (
            <span className={Number(row.stock_quantity) <= (row.reorder_level || 0) ? 'text-red-600 font-medium' : ''}>
                {row.stock_quantity} {row.unit}
            </span>
        )},
        { header: 'Rate', accessor: 'rate', cell: (row) => formatCurrency(row.rate || row.unit_price) },
        { header: 'Status', accessor: 'status', cell: (row) => (
            <Badge variant={Number(row.stock_quantity) <= (row.reorder_level || 0) ? 'destructive' : 'success'}>
                {Number(row.stock_quantity) <= (row.reorder_level || 0) ? 'Low Stock' : 'In Stock'}
            </Badge>
        )},
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/inventory/items/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={items} searchPlaceholder="Search inventory..." />;
}
