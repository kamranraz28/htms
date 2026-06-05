import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Link } from '@inertiajs/react';
import { formatDate } from '@/Lib/utils';

export default function Assignments({ assignments = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Shift', accessor: 'shift_name', cell: (row) => row.shift?.name || '-' },
        { header: 'Start', accessor: 'start_date', cell: (row) => formatDate(row.start_date, 'short') },
        { header: 'End', accessor: 'end_date', cell: (row) => row.end_date ? formatDate(row.end_date, 'short') : 'Ongoing' },
        { header: 'Recurring', accessor: 'is_recurring', cell: (row) => row.is_recurring ? 'Yes' : 'No' },
    ];

    return (
        <AuthenticatedLayout header="Shift Assignments">
            <PageHeader title="Shift Assignments" description="Manage shift assignments" actions={<Link href="/hr/shifts"><Button variant="outline">Back to Shifts</Button></Link>} />
            <DataTable columns={columns} data={assignments} searchPlaceholder="Search assignments..." />
        </AuthenticatedLayout>
    );
}
