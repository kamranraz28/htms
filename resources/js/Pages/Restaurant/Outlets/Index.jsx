import { router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ outlets = [] }) {
    const handleDelete = async (outlet) => {
        const confirmed = await confirmDelete({
            title: 'Delete Outlet?',
            text: `Delete "${outlet.name}"? This cannot be undone.`,
        });
        if (confirmed) router.delete(route('restaurant.outlets.destroy', outlet.id));
    };

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/restaurant/outlets/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Type', accessor: 'type', cell: (row) => <span className="capitalize">{row.type}</span> },
        { header: 'Capacity', accessor: 'capacity' },
        { header: 'Floor', accessor: 'floor' },
        { header: 'Status', accessor: 'is_active', cell: (row) => <StatusBadge status={row.is_active} /> },
        {
            header: 'Actions',
            accessor: 'id',
            className: 'w-32',
            cell: (row) => (
                <div className="flex gap-2">
                    <Link href={`/restaurant/outlets/${row.id}/edit`}>
                        <Button variant="outline" size="sm">Edit</Button>
                    </Link>
                    <Button variant="destructive" size="sm" onClick={() => handleDelete(row)}>Delete</Button>
                </div>
            ),
        },
    ];

    return (
        <AuthenticatedLayout header="Outlets">
            <PageHeader title="Outlets" description="Manage restaurant outlets" actions={<Link href="/restaurant/outlets/create"><Button>+ Add Outlet</Button></Link>} />
            <DataTable columns={columns} data={outlets} />
        </AuthenticatedLayout>
    );
}
