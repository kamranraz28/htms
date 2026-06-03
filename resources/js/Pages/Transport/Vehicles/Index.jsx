import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ vehicles = [] }) {
    const columns = [
        { header: 'Vehicle', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/transport/vehicles/${row.id}/edit`} className="text-amber-600 font-medium">{row.name || row.registration_number}</Link>
        )},
        { header: 'Registration', accessor: 'registration_number' },
        { header: 'Type', accessor: 'type' },
        { header: 'Capacity', accessor: 'capacity', cell: (row) => `${row.capacity} persons` },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'available'} /> },
    ];

    return (
        <AuthenticatedLayout header="Vehicle Management">
            <PageHeader title="Vehicles" description="Manage transport fleet" actions={<Link href="/transport/vehicles/create"><Button>+ Add Vehicle</Button></Link>} />
            <DataTable columns={columns} data={vehicles} />
        </AuthenticatedLayout>
    );
}
