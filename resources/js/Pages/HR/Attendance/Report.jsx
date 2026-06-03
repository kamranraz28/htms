import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { DataTable } from '@/Components/ui/DataTable';
import { usePage } from '@inertiajs/react';

export default function Report({ employees = [], from, to }) {
    const columns = [
        { header: 'Employee', accessor: 'name' },
        { header: 'Present', accessor: 'present_days' },
        { header: 'Absent', accessor: 'absent_days' },
        { header: 'Leave', accessor: 'leave_days' },
        { header: 'Late', accessor: 'late_days' },
        { header: 'Attendance %', accessor: 'percentage', cell: (row) => `${row.percentage || 0}%` },
    ];

    return (
        <AuthenticatedLayout header="Attendance Report">
            <PageHeader title="Attendance Report" description={`${from} to ${to}`} />
            <Card glass>
                <CardHeader><CardTitle>Monthly Summary</CardTitle></CardHeader>
                <CardContent><DataTable columns={columns} data={employees} searchable={false} /></CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
