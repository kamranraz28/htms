import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';

export default function Index({ checkins = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || '-' },
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || '-' },
        { header: 'Check-in', accessor: 'check_in', cell: (row) => formatDate(row.check_in) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Actions', cell: (row) => (
            <Link href={`/pms/check-ins/${row.id}/process`}><Button size="sm">Process</Button></Link>
        )},
    ];

    return (
        <AuthenticatedLayout header="Check-ins">
            <PageHeader title="Check-ins" description="Process guest check-ins" />
            <DataTable columns={columns} data={checkins} />
        </AuthenticatedLayout>
    );
}
