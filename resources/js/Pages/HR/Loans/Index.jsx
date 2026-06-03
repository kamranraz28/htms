import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Index({ loans = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Amount', accessor: 'amount', cell: (row) => formatCurrency(row.amount) },
        { header: 'Paid', accessor: 'paid_amount', cell: (row) => formatCurrency(row.paid_amount || 0) },
        { header: 'Balance', accessor: 'balance', cell: (row) => formatCurrency((row.amount || 0) - (row.paid_amount || 0)) },
        { header: 'Date', accessor: 'loan_date', cell: (row) => formatDate(row.loan_date, 'short') },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Loan Management">
            <PageHeader title="Loans" description="Employee loan management" actions={<Button>+ Add Loan</Button>} />
            <DataTable columns={columns} data={loans} />
        </AuthenticatedLayout>
    );
}
