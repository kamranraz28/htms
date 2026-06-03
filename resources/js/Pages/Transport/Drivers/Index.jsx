import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ drivers = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/transport/drivers/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'License', accessor: 'license_number' },
        { header: 'Phone', accessor: 'phone' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'available'} /> },
    ];

    return (
        <AuthenticatedLayout header="Drivers">
            <PageHeader title="Drivers" description="Manage transport drivers" actions={<Link href="/transport/drivers/create"><Button>+ Add Driver</Button></Link>} />
            <DataTable columns={columns} data={drivers} />
        </AuthenticatedLayout>
    );
}
