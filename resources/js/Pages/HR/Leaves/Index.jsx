import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ leaves = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', sortable: true, cell: (row) => row.employee?.name || '-' },
        { header: 'Type', accessor: 'leave_type', cell: (row) => row.leaveType?.name || '-' },
        { header: 'From', accessor: 'start_date', cell: (row) => formatDate(row.start_date, 'short') },
        { header: 'To', accessor: 'end_date', cell: (row) => formatDate(row.end_date, 'short') },
        { header: 'Days', accessor: 'total_days', cell: (row) => row.total_days || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                {row.status === 'pending' && (
                    <><form method="POST" action={route('hr.leaves.approve', row.id)} className="inline"><input type="hidden" name="_token" value={window._token} /><Button variant="ghost" size="sm" type="submit">Approve</Button></form>
                    <form method="POST" action={route('hr.leaves.reject', row.id)} className="inline"><input type="hidden" name="_token" value={window._token} /><Button variant="ghost" size="sm" type="submit">Reject</Button></form></>
                )}
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Leave Requests">
            <PageHeader title="Leave Requests" description="Manage employee leave requests" actions={<Link href="/hr/leaves/create"><Button>+ Apply Leave</Button></Link>} />
            <DataTable columns={columns} data={leaves} searchPlaceholder="Search leave requests..." />
        </AuthenticatedLayout>
    );
}
