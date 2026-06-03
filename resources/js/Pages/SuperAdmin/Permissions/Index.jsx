import { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Dialog, DialogTitle } from '@/Components/ui/Dialog';

export default function Index({ permissions = [] }) {
    const [deleteId, setDeleteId] = useState(null);

    const handleDelete = () => {
        if (!deleteId) return;
        router.delete(`/admin/permissions/${deleteId}`, {
            preserveScroll: true,
            onSuccess: () => setDeleteId(null),
        });
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <span className="font-medium text-gray-900 dark:text-white capitalize">{row.name}</span>
        )},
        { header: 'Guard', accessor: 'guard_name', cell: (row) => <Badge variant="secondary">{row.guard_name}</Badge> },
        { header: 'Group', accessor: 'group', cell: (row) => <Badge>{row.group || row.name?.split('.')[0] || 'General'}</Badge> },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/admin/permissions/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => setDeleteId(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Permission Management">
            <PageHeader
                title="Permissions"
                description="View all system permissions"
                actions={<Link href="/admin/permissions/create"><Button>+ Add Permission</Button></Link>}
            />
            <DataTable columns={columns} data={permissions} searchPlaceholder="Search permissions..." />

            <Dialog open={!!deleteId} onClose={() => setDeleteId(null)}>
                <DialogTitle>Delete Permission</DialogTitle>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">Are you sure? This action cannot be undone.</p>
                <div className="mt-6 flex justify-end gap-3">
                    <Button variant="outline" onClick={() => setDeleteId(null)}>Cancel</Button>
                    <Button variant="destructive" onClick={handleDelete}>Delete</Button>
                </div>
            </Dialog>
        </AuthenticatedLayout>
    );
}
