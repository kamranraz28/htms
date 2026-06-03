import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Index({ properties = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/admin/properties/${row.id}/edit`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">
                {row.name}
            </Link>
        )},
        { header: 'Code', accessor: 'code' },
        { header: 'Location', accessor: 'location' },
        { header: 'Contact', accessor: 'contact_email' },
        { header: 'Phone', accessor: 'contact_phone' },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status} /> },
    ];

    return (
        <AuthenticatedLayout header="Property Management">
            <PageHeader title="Properties" description="Manage resort properties" actions={<Link href="/admin/properties/create"><Button>+ Add Property</Button></Link>} />
            <DataTable columns={columns} data={properties} />
        </AuthenticatedLayout>
    );
}

