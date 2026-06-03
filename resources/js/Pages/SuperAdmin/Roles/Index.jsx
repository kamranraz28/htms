import { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Dialog, DialogTitle } from '@/Components/ui/Dialog';

export default function Index({ roles = [] }) {
    const [deleteId, setDeleteId] = useState(null);

    const handleDelete = () => {
        if (!deleteId) return;
        router.delete(`/admin/roles/${deleteId}`, {
            preserveScroll: true,
            onSuccess: () => setDeleteId(null),
        });
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/admin/roles/${row.id}/edit`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.name}
            </Link>
        )},
        { header: 'Guard Name', accessor: 'guard_name' },
        { header: 'Permissions', accessor: 'permissions_count', cell: (row) => (
            <Badge variant="secondary">{row.permissions_count || row.permissions?.length || 0} permissions</Badge>
        )},
        { header: 'Users', accessor: 'users_count', cell: (row) => (
            <span className="text-sm text-gray-600 dark:text-gray-400">{row.users_count || 0} users</span>
        )},
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/admin/roles/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => setDeleteId(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Role Management">
            <PageHeader
                title="Roles"
                description="Manage user roles and their permissions"
                actions={<Link href="/admin/roles/create"><Button>+ Add Role</Button></Link>}
            />
            <DataTable columns={columns} data={roles} searchPlaceholder="Search roles..." />

            <Dialog open={!!deleteId} onClose={() => setDeleteId(null)}>
                <DialogTitle>Delete Role</DialogTitle>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">Are you sure? This action cannot be undone.</p>
                <div className="mt-6 flex justify-end gap-3">
                    <Button variant="outline" onClick={() => setDeleteId(null)}>Cancel</Button>
                    <Button variant="destructive" onClick={handleDelete}>Delete</Button>
                </div>
            </Dialog>
        </AuthenticatedLayout>
    );
}
