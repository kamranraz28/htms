import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { formatDate } from '@/Lib/utils';

export default function Index({ assignments = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Shift', accessor: 'shift_name', cell: (row) => row.shift?.name || '-' },
        { header: 'Start Date', accessor: 'start_date', cell: (row) => formatDate(row.start_date, 'short') },
        { header: 'End Date', accessor: 'end_date', cell: (row) => row.end_date ? formatDate(row.end_date, 'short') : 'Ongoing' },
        { header: 'Recurring', accessor: 'is_recurring', cell: (row) => row.is_recurring ? 'Yes' : 'No' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/hr/shift-assignments/${row.id}/edit`}><Button variant="ghost" size="sm">Edit</Button></Link>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Shift Assignments">
            <PageHeader title="Shift Assignments" description="Manage all shift assignments" actions={<Link href="/hr/shift-assignments/create"><Button>+ New Assignment</Button></Link>} />
            <DataTable columns={columns} data={assignments} />
        </AuthenticatedLayout>
    );
}
