import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatDate } from '@/Lib/utils';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ laundry = [] }) {
    const handleDelete = async (id) => {
        const confirmed = await confirmDelete({ title: 'Delete Laundry Item?' });
        if (confirmed) router.delete(`/housekeeping/laundry/${id}`, { preserveScroll: true });
    };

    const columns = [
        { header: 'Item', accessor: 'item_type', cell: (row) => <span className="capitalize">{row.item_type}</span> },
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || row.room?.room_number || '-' },
        { header: 'Qty', accessor: 'quantity' },
        { header: 'Service', accessor: 'service_type', cell: (row) => <span className="capitalize">{row.service_type?.replace(/_/g, ' ')}</span> },
        { header: 'Charge', accessor: 'total_charge', cell: (row) => row.total_charge ? `$${row.total_charge}` : '-' },
        { header: 'Received', accessor: 'received_at', cell: (row) => row.received_at ? formatDate(row.received_at, 'short') : '-' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/housekeeping/laundry/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Laundry">
            <PageHeader title="Laundry" description="Manage laundry items" actions={<Link href="/housekeeping/laundry/create"><Button>+ Add Laundry</Button></Link>} />
            <DataTable columns={columns} data={laundry} searchPlaceholder="Search laundry..." />
        </AuthenticatedLayout>
    );
}
