import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ ratePlans = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/pms/rate-plans/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Rate', accessor: 'rate', cell: (row) => formatCurrency(row.rate || row.base_rate) },
        { header: 'Room Type', accessor: 'room_type_name', cell: (row) => row.room_type?.name || '-' },
        { header: 'Season', accessor: 'season' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Rate Plans">
            <PageHeader title="Rate Plans" description="Manage room pricing" actions={<Link href="/pms/rate-plans/create"><Button>+ Add Rate Plan</Button></Link>} />
            <DataTable columns={columns} data={ratePlans} />
        </AuthenticatedLayout>
    );
}
