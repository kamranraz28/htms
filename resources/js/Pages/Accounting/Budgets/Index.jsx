import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ budgets = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Fiscal Year', accessor: 'fiscal_year' },
        { header: 'Budgeted', accessor: 'budgeted_amount', cell: (row) => formatCurrency(row.budgeted_amount) },
        { header: 'Actual', accessor: 'actual_amount', cell: (row) => formatCurrency(row.actual_amount || 0) },
        { header: 'Variance', accessor: 'variance', cell: (row) => {
            const variance = (row.budgeted_amount || 0) - (row.actual_amount || 0);
            return <span className={variance >= 0 ? 'text-emerald-600' : 'text-red-600'}>{formatCurrency(variance)}</span>;
        }},
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'active'} /> },
    ];

    return (
        <AuthenticatedLayout header="Budget Management">
            <PageHeader title="Budgets" description="Manage financial budgets" actions={<Button>+ Create Budget</Button>} />
            <DataTable columns={columns} data={budgets} />
        </AuthenticatedLayout>
    );
}
