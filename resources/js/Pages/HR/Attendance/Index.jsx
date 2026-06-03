import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';
import { useState } from 'react';

export default function Index({ attendance = [] }) {
    const [date, setDate] = useState(new Date().toISOString().split('T')[0]);
    const columns = [
        { header: 'Employee', accessor: 'employee_name', cell: (row) => row.employee?.name || '-' },
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Check In', accessor: 'check_in', cell: (row) => row.check_in || '-' },
        { header: 'Check Out', accessor: 'check_out', cell: (row) => row.check_out || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'present'} /> },
    ];

    return (
        <AuthenticatedLayout header="Attendance">
            <PageHeader title="Attendance" description="Track employee attendance">
                <div className="flex gap-2"><Input type="date" value={date} onChange={(e) => setDate(e.target.value)} className="w-40" /><Button variant="outline">Mark All Present</Button></div>
            </PageHeader>
            <DataTable columns={columns} data={attendance} />
        </AuthenticatedLayout>
    );
}
