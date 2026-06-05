import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ roles = [] }) {
    const handleDelete = async (id) => {
        const confirmed = await confirmDelete({ title: 'Delete Role?' });
        if (confirmed) router.delete(`/admin/roles/${id}`, { preserveScroll: true });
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
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/admin/roles/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Roles">
            <PageHeader title="Roles" description="Manage user roles and permissions" actions={<Link href="/admin/roles/create"><Button>+ Add Role</Button></Link>} />
            <DataTable columns={columns} data={roles} />
        </AuthenticatedLayout>
    );
}
