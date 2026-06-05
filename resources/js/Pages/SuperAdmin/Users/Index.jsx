import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Avatar } from '@/Components/ui/Avatar';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ users = [] }) {
    const handleDelete = async (id) => {
        const confirmed = await confirmDelete({ title: 'Delete User?' });
        if (confirmed) router.delete(`/admin/users/${id}`, { preserveScroll: true });
    };

    const columns = [
        { header: 'User', accessor: 'name', sortable: true, cell: (row) => (
            <div className="flex items-center gap-2">
                <Avatar name={row.name} size="sm" />
                <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">{row.name}</p>
                    <p className="text-xs text-gray-500">{row.email}</p>
                </div>
            </div>
        )},
        { header: 'Role', accessor: 'roles', cell: (row) => <StatusBadge status={row.roles?.[0]?.name || 'user'} /> },
        { header: 'Status', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active ? 'active' : 'inactive'} /> },
        { header: 'Last Login', accessor: 'last_login_at', cell: (row) => row.last_login_at || 'Never' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/admin/users/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="User Management">
            <PageHeader
                title="Users"
                description="Manage system users and their roles"
                actions={<Link href="/admin/users/create"><Button>+ Add User</Button></Link>}
            />
            <DataTable columns={columns} data={users} searchPlaceholder="Search users..." />
        </AuthenticatedLayout>
    );
}
