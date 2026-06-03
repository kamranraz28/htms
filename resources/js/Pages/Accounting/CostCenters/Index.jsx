import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ centers = [] }) {
    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Code', accessor: 'code' },
        { header: 'Budget', accessor: 'budget', cell: (row) => formatCurrency(row.budget || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'active'} /> },
    ];

    return (
        <AuthenticatedLayout header="Cost Centers">
            <PageHeader title="Cost Centers" description="Manage cost centers" actions={<Button>+ Add Center</Button>} />
            <DataTable columns={columns} data={centers} />
        </AuthenticatedLayout>
    );
}
