import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ tiers = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Min Points', accessor: 'min_points' },
        { header: 'Discount %', accessor: 'discount_percentage', cell: (row) => `${row.discount_percentage}%` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Loyalty Tiers">
            <PageHeader title="Loyalty Tiers" description="Manage membership levels" actions={<Button>+ Add Tier</Button>} />
            <DataTable columns={columns} data={tiers} />
        </AuthenticatedLayout>
    );
}
