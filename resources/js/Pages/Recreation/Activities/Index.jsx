import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ activities = [] }) {
    const columns = [
        { header: 'Activity', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/recreation/activities/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Category', accessor: 'category' },
        { header: 'Duration', accessor: 'duration', cell: (row) => `${row.duration} mins` },
        { header: 'Price', accessor: 'price', cell: (row) => formatCurrency(row.price) },
        { header: 'Capacity', accessor: 'capacity', cell: (row) => `${row.capacity} persons` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'active'} /> },
    ];

    return (
        <AuthenticatedLayout header="Recreation Activities">
            <PageHeader title="Activities" description="Manage resort activities" actions={<Link href="/recreation/activities/create"><Button>+ Add Activity</Button></Link>} />
            <DataTable columns={columns} data={activities} />
        </AuthenticatedLayout>
    );
}
