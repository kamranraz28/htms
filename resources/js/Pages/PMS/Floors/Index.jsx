import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';

export default function Index({ floors = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/pms/floors/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Building', accessor: 'building_name', cell: (row) => row.building?.name || '-' },
        { header: 'Rooms', accessor: 'rooms_count', cell: (row) => `${row.rooms_count || 0} rooms` },
    ];

    return (
        <AuthenticatedLayout header="Floors">
            <PageHeader title="Floors" description="Manage floors" actions={<Link href="/pms/floors/create"><Button>+ Add Floor</Button></Link>} />
            <DataTable columns={columns} data={floors} />
        </AuthenticatedLayout>
    );
}
