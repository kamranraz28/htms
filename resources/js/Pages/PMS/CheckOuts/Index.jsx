import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Index({ checkout = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || row.reservation?.guest?.name || '-' },
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || '-' },
        { header: 'Check-out', accessor: 'check_out', cell: (row) => formatDate(row.check_out) },
        { header: 'Balance', accessor: 'balance', cell: (row) => formatCurrency(row.balance || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Actions', cell: (row) => (
            <Link href={`/pms/check-outs/${row.id}/process`}><Button size="sm" variant="outline">Process</Button></Link>
        )},
    ];

    return (
        <AuthenticatedLayout header="Check-outs">
            <PageHeader title="Check-outs" description="Process guest check-outs" />
            <DataTable columns={columns} data={checkout} />
        </AuthenticatedLayout>
    );
}
