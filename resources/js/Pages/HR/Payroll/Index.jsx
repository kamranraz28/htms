import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Index({ payrolls = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => (
            <Link href={`/hr/payroll/${row.id}`} className="text-amber-600 font-medium">{row.employee?.name || '-'}</Link>
        )},
        { header: 'Month', accessor: 'month', sortable: true },
        { header: 'Basic', accessor: 'basic_salary', cell: (row) => formatCurrency(row.basic_salary || 0) },
        { header: 'Allowances', accessor: 'allowances', cell: (row) => formatCurrency(row.allowances || 0) },
        { header: 'Deductions', accessor: 'deductions', cell: (row) => formatCurrency(row.deductions || 0) },
        { header: 'Net Pay', accessor: 'net_pay', cell: (row) => <span className="font-bold">{formatCurrency(row.net_pay || 0)}</span> },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
    ];

    return (
        <AuthenticatedLayout header="Payroll">
            <PageHeader title="Payroll" description="Employee salary management" actions={<Button>Run Payroll</Button>} />
            <DataTable columns={columns} data={payrolls} />
        </AuthenticatedLayout>
    );
}
