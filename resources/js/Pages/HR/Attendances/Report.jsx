import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate } from '@/Lib/utils';

export default function Report({ attendances = [], filters = {} }) {
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Department', accessor: 'department', cell: (row) => row.employee?.department?.name || '-' },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Check In', accessor: 'check_in', cell: (row) => row.check_in || '-' },
        { header: 'Check Out', accessor: 'check_out', cell: (row) => row.check_out || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => (
            <Badge variant={row.status === 'present' ? 'success' : row.status === 'absent' ? 'destructive' : row.status === 'late' ? 'warning' : 'secondary'}>{row.status}</Badge>
        )},
    ];

    return (
        <AuthenticatedLayout header="Attendance Report">
            <PageHeader title="Attendance Report" description="View attendance reports" actions={<Link href="/hr/attendances"><Button variant="outline">Back</Button></Link>} />
            <Card glass className="mb-6">
                <CardHeader><CardTitle>Filters</CardTitle></CardHeader>
                <CardContent className="flex gap-4 flex-wrap">
                    <Input label="Start Date" type="date" defaultValue={filters.start_date || ''} />
                    <Input label="End Date" type="date" defaultValue={filters.end_date || ''} />
                </CardContent>
            </Card>
            <DataTable columns={columns} data={attendances} searchPlaceholder="Search..." />
        </AuthenticatedLayout>
    );
}
