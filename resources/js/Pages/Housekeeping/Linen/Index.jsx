import { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Dialog, DialogTitle } from '@/Components/ui/Dialog';

export default function Index({ linen = [] }) {
    const [deleteId, setDeleteId] = useState(null);

    const handleDelete = () => {
        if (!deleteId) return;
        router.delete(`/housekeeping/linen/${deleteId}`, {
            preserveScroll: true,
            onSuccess: () => setDeleteId(null),
        });
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Code', accessor: 'code', cell: (row) => row.code || '-' },
        { header: 'Type', accessor: 'type', cell: (row) => <span className="capitalize">{row.type?.replace(/_/g, ' ')}</span> },
        { header: 'Total', accessor: 'quantity' },
        { header: 'Available', accessor: 'available' },
        { header: 'Damaged', accessor: 'damaged' },
        { header: 'Lost', accessor: 'lost' },
        { header: 'Unit Cost', accessor: 'unit_cost', cell: (row) => row.unit_cost ? `$${row.unit_cost}` : '-' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/housekeeping/linen/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => setDeleteId(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Linen Tracking">
            <PageHeader title="Linen" description="Track linen inventory" actions={<Link href="/housekeeping/linen/create"><Button>+ Add Linen</Button></Link>} />
            <DataTable columns={columns} data={linen} searchPlaceholder="Search linen..." />

            <Dialog open={!!deleteId} onClose={() => setDeleteId(null)}>
                <DialogTitle>Delete Linen Item</DialogTitle>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">Are you sure? This action cannot be undone.</p>
                <div className="mt-6 flex justify-end gap-3">
                    <Button variant="outline" onClick={() => setDeleteId(null)}>Cancel</Button>
                    <Button variant="destructive" onClick={handleDelete}>Delete</Button>
                </div>
            </Dialog>
        </AuthenticatedLayout>
    );
}
