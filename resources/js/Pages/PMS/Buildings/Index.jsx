import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';

export default function Index({ buildings = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/pms/buildings/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Floors', accessor: 'floors_count', cell: (row) => `${row.floors_count || 0} floors` },
        { header: 'Property', accessor: 'property_name', cell: (row) => row.property?.name || '-' },
    ];

    return (
        <AuthenticatedLayout header="Buildings">
            <PageHeader title="Buildings" description="Manage property buildings" actions={<Link href="/pms/buildings/create"><Button>+ Add Building</Button></Link>} />
            <DataTable columns={columns} data={buildings} />
        </AuthenticatedLayout>
    );
}
