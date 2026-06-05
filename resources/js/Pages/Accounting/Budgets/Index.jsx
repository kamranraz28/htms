import { Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ budgets = [] }) {
    const columns = [
        { header: 'Account', accessor: 'account.name', sortable: false, cell: (row) => row.account?.name || 'N/A' },
        { header: 'Fiscal Year', accessor: 'fiscal_year' },
        { header: 'Budgeted', accessor: 'amount', cell: (row) => formatCurrency(row.amount) },
        { header: 'Actual', accessor: 'actual_amount', cell: (row) => formatCurrency(row.actual_amount || 0) },
        { header: 'Variance', accessor: 'variance', cell: (row) => {
            const variance = (row.amount || 0) - (row.actual_amount || 0);
            return <span className={variance >= 0 ? 'text-emerald-600' : 'text-red-600'}>{formatCurrency(variance)}</span>;
        }},
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'draft'} /> },
    ];

    return (
        <AuthenticatedLayout header="Budget Management">
            <PageHeader title="Budgets" description="Manage financial budgets" actions={<Link href={route('accounting.budgets.create')}><Button>+ Create Budget</Button></Link>} />
            <DataTable columns={columns} data={budgets} />
        </AuthenticatedLayout>
    );
}
