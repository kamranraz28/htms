import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ leaves = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Type', accessor: 'leave_type', sortable: true },
        { header: 'From', accessor: 'from_date', cell: (row) => formatDate(row.from_date, 'short') },
        { header: 'To', accessor: 'to_date', cell: (row) => formatDate(row.to_date, 'short') },
        { header: 'Days', accessor: 'days' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                {row.status === 'pending' && (
                    <><Button size="sm" variant="success" className="h-7 text-xs">Approve</Button><Button size="sm" variant="destructive" className="h-7 text-xs">Reject</Button></>
                )}
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Leave Management">
            <PageHeader title="Leave Requests" description="Manage employee leave" actions={<Link href="/hr/leave-requests/create"><Button>+ Apply Leave</Button></Link>} />
            <DataTable columns={columns} data={leaves} />
        </AuthenticatedLayout>
    );
}
