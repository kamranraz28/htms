import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { confirmDelete } from '@/Lib/confirmDelete';

export default function Index({ linen = [] }) {
    const handleDelete = async (id) => {
        const confirmed = await confirmDelete({ title: 'Delete Linen Item?' });
        if (confirmed) router.delete(`/housekeeping/linen/${id}`, { preserveScroll: true });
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
                <Button variant="ghost" size="sm" onClick={() => handleDelete(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Linen">
            <PageHeader title="Linen" description="Manage linen inventory" actions={<Link href="/housekeeping/linen/create"><Button>+ Add Linen</Button></Link>} />
            <DataTable columns={columns} data={linen} searchPlaceholder="Search linen..." />
        </AuthenticatedLayout>
    );
}
