import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ halls = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/banquet/halls/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Capacity', accessor: 'capacity', cell: (row) => `${row.capacity} guests` },
        { header: 'Rate', accessor: 'rate', cell: (row) => formatCurrency(row.rate) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Banquet Halls">
            <PageHeader title="Banquet Halls" description="Manage event venues" actions={<Link href="/banquet/halls/create"><Button>+ Add Hall</Button></Link>} />
            <DataTable columns={columns} data={halls} />
        </AuthenticatedLayout>
    );
}
