import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Index({ assets = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/accounting/fixed-assets/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Category', accessor: 'category' },
        { header: 'Purchase Price', accessor: 'purchase_price', cell: (row) => formatCurrency(row.purchase_price) },
        { header: 'Purchase Date', accessor: 'purchase_date', cell: (row) => formatDate(row.purchase_date, 'short') },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'active'} /> },
    ];

    return (
        <AuthenticatedLayout header="Fixed Assets">
            <PageHeader title="Fixed Assets" description="Manage company assets" actions={<Link href="/accounting/fixed-assets/create"><Button>+ Add Asset</Button></Link>} />
            <DataTable columns={columns} data={assets} />
        </AuthenticatedLayout>
    );
}
