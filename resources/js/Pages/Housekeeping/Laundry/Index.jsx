import { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Dialog, DialogTitle } from '@/Components/ui/Dialog';
import { formatDate } from '@/Lib/utils';

export default function Index({ laundry = [] }) {
    const [deleteId, setDeleteId] = useState(null);

    const handleDelete = () => {
        if (!deleteId) return;
        router.delete(`/housekeeping/laundry/${deleteId}`, {
            preserveScroll: true,
            onSuccess: () => setDeleteId(null),
        });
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
                <Button variant="ghost" size="sm" onClick={() => setDeleteId(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Laundry Management">
            <PageHeader title="Laundry" description="Track laundry items" actions={<Link href="/housekeeping/laundry/create"><Button>+ Add Laundry</Button></Link>} />
            <DataTable columns={columns} data={laundry} searchPlaceholder="Search laundry..." />

            <Dialog open={!!deleteId} onClose={() => setDeleteId(null)}>
                <DialogTitle>Delete Laundry Item</DialogTitle>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">Are you sure? This action cannot be undone.</p>
                <div className="mt-6 flex justify-end gap-3">
                    <Button variant="outline" onClick={() => setDeleteId(null)}>Cancel</Button>
                    <Button variant="destructive" onClick={handleDelete}>Delete</Button>
                </div>
            </Dialog>
        </AuthenticatedLayout>
    );
}
