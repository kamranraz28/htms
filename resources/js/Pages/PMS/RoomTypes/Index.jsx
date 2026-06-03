import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ roomTypes = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/pms/room-types/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Base Price', accessor: 'base_price', cell: (row) => formatCurrency(row.base_price) },
        { header: 'Capacity', accessor: 'capacity', cell: (row) => `${row.capacity} guests` },
        { header: 'Size', accessor: 'size_sqft', cell: (row) => row.size_sqft ? `${row.size_sqft} sq.ft` : '-' },
        { header: 'Rooms', accessor: 'rooms_count', cell: (row) => row.rooms_count || 0 },
    ];

    return (
        <AuthenticatedLayout header="Room Types">
            <PageHeader title="Room Types" description="Manage room categories and types" actions={<Link href="/pms/room-types/create"><Button>+ Add Room Type</Button></Link>} />
            <DataTable columns={columns} data={roomTypes} />
        </AuthenticatedLayout>
    );
}
