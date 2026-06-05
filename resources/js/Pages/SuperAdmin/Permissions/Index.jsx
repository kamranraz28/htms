import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ permissions = [] }) {
    const handleDelete = async (id) => {
        const confirmed = await confirmDelete({ title: 'Delete Permission?' });
        if (confirmed) router.delete(`/admin/permissions/${id}`, { preserveScroll: true });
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
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Permissions">
            <PageHeader title="Permissions" description="Manage system permissions" actions={<Link href="/admin/permissions/create"><Button>+ Add Permission</Button></Link>} />
            <DataTable columns={columns} data={permissions} />
        </AuthenticatedLayout>
    );
}
