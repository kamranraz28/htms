import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ shifts = [] }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Date', accessor: 'date' },
        { header: 'Start', accessor: 'start_time' },
        { header: 'End', accessor: 'end_time' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'scheduled'} /> },
    ];

    return (
        <AuthenticatedLayout header="Shift Management">
            <PageHeader title="Shifts" description="Manage employee shifts" actions={<Button>+ Assign Shift</Button>} />
            <DataTable columns={columns} data={shifts} />
        </AuthenticatedLayout>
    );
}
