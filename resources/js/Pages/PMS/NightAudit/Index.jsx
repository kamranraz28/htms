import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ auditLog = [], summary = {} }) {
    const columns = [
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || '-' },
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
        { header: 'Revenue', accessor: 'revenue', cell: (row) => formatCurrency(row.revenue || 0) },
    ];

    return (
        <AuthenticatedLayout header="Night Audit">
            <PageHeader title="Night Audit" description="End of day processing" actions={<Button>Run Night Audit</Button>} />
            <div className="grid gap-4 sm:grid-cols-4 mb-6">
                <Card glass><CardContent className="p-4 text-center"><p className="text-xl font-bold text-amber-600">{summary.occupied || 0}</p><p className="text-xs text-gray-500">Occupied</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-xl font-bold text-emerald-600">{summary.available || 0}</p><p className="text-xs text-gray-500">Available</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-xl font-bold text-blue-600">{summary.checkins || 0}</p><p className="text-xs text-gray-500">Today Check-ins</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-xl font-bold text-purple-600">{formatCurrency(summary.revenue || 0)}</p><p className="text-xs text-gray-500">Today Revenue</p></CardContent></Card>
            </div>
            <Card glass><CardHeader><CardTitle>Room Status Overview</CardTitle></CardHeader><CardContent><DataTable columns={columns} data={auditLog} searchable={false} /></CardContent></Card>
        </AuthenticatedLayout>
    );
}
