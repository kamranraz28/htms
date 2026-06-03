import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Index({ transactions = [] }) {
    const columns = [
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Description', accessor: 'description' },
        { header: 'Account', accessor: 'account_name', cell: (row) => row.account?.name || '-' },
        { header: 'Type', accessor: 'type', cell: (row) => <StatusBadge status={row.type} /> },
        { header: 'Amount', accessor: 'amount', cell: (row) => formatCurrency(row.amount) },
    ];

    return (
        <AuthenticatedLayout header="Transactions">
            <PageHeader title="Transactions" description="All financial transactions" />
            <DataTable columns={columns} data={transactions} />
        </AuthenticatedLayout>
    );
}
