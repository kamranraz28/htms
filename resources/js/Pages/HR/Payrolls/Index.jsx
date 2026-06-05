import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ payrolls = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', sortable: true, cell: (row) => row.employee?.name || '-' },
        { header: 'Period', accessor: 'period', cell: (row) => `${row.month}/${row.year}` },
        { header: 'Gross', accessor: 'gross_salary', cell: (row) => formatCurrency(row.gross_salary || 0) },
        { header: 'Net', accessor: 'net_salary', cell: (row) => formatCurrency(row.net_salary || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        { header: 'Payment Date', accessor: 'payment_date', cell: (row) => row.payment_date ? formatDate(row.payment_date) : '-' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/hr/payrolls/${row.id}`}><Button variant="ghost" size="sm">View</Button></Link>
                <Link href={`/hr/payrolls/${row.id}/payslip`}><Button variant="ghost" size="sm">Payslip</Button></Link>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Payroll">
            <PageHeader title="Payroll" description="Manage employee payroll" actions={
                <div className="flex gap-2">
                    <Link href="/hr/payrolls/create"><Button>+ Generate Payroll</Button></Link>
                </div>
            } />
            <DataTable columns={columns} data={payrolls} searchPlaceholder="Search payroll..." />
        </AuthenticatedLayout>
    );
}
