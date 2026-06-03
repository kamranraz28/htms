import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';

export default function Index({ categories = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Description', accessor: 'description', cell: (row) => row.description || '-' },
        { header: 'Sort Order', accessor: 'sort_order' },
    ];

    return (
        <AuthenticatedLayout header="Room Categories">
            <PageHeader title="Room Categories" description="Categorize rooms" actions={<Button>+ Add Category</Button>} />
            <DataTable columns={columns} data={categories} />
        </AuthenticatedLayout>
    );
}
