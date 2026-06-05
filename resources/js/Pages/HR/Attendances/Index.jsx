import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Link } from '@inertiajs/react';
import { formatDate } from '@/Lib/utils';

export default function Index({ attendances = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Check In', accessor: 'check_in', cell: (row) => row.check_in || '-' },
        { header: 'Check Out', accessor: 'check_out', cell: (row) => row.check_out || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => (
            <Badge variant={row.status === 'present' ? 'success' : row.status === 'absent' ? 'destructive' : row.status === 'late' ? 'warning' : 'secondary'}>{row.status}</Badge>
        )},
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/hr/attendances/${row.id}/edit`}><Button variant="ghost" size="sm">Edit</Button></Link>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Attendance">
            <PageHeader title="Attendance" description="Manage employee attendance" actions={
                <div className="flex gap-2">
                    <Link href="/hr/attendances/report"><Button variant="outline">Report</Button></Link>
                    <Link href="/hr/attendances/create"><Button>+ Mark Attendance</Button></Link>
                </div>
            } />
            <DataTable columns={columns} data={attendances} searchPlaceholder="Search attendance..." />
        </AuthenticatedLayout>
    );
}
