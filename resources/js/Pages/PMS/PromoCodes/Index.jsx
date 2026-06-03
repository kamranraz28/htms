import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ promoCodes = [] }) {
    const columns = [
        { header: 'Code', accessor: 'code', sortable: true, cell: (row) => (
            <span className="font-mono text-amber-600 font-bold">{row.code}</span>
        )},
        { header: 'Discount', accessor: 'discount', cell: (row) => row.discount_type === 'percentage' ? `${row.discount}%` : `₹${row.discount}` },
        { header: 'Valid From', accessor: 'valid_from', cell: (row) => formatDate(row.valid_from, 'short') },
        { header: 'Valid To', accessor: 'valid_to', cell: (row) => formatDate(row.valid_to, 'short') },
        { header: 'Uses', accessor: 'max_uses', cell: (row) => `${row.used_count || 0} / ${row.max_uses || '∞'}` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Promo Codes">
            <PageHeader title="Promo Codes" description="Manage promotional discount codes" actions={<Button>+ Add Code</Button>} />
            <DataTable columns={columns} data={promoCodes} />
        </AuthenticatedLayout>
    );
}
