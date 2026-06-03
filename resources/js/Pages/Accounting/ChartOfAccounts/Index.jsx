import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { formatCurrency } from '@/Lib/utils';

export default function Index({ accounts = [] }) {
    const columns = [
        { header: 'Code', accessor: 'code', cell: (row) => <span className="font-mono text-sm">{row.code}</span> },
        { header: 'Name', accessor: 'name', sortable: true, cell: (row) => (
            <Link href={`/accounting/chart-of-accounts/${row.id}/edit`} className="text-amber-600 font-medium">{row.name}</Link>
        )},
        { header: 'Type', accessor: 'type', cell: (row) => <Badge variant="secondary" className="capitalize">{row.type}</Badge> },
        { header: 'Balance', accessor: 'balance', cell: (row) => formatCurrency(row.balance || 0) },
        { header: 'Status', accessor: 'status', cell: (row) => <Badge variant={row.status === 'active' ? 'success' : 'secondary'}>{row.status}</Badge> },
    ];

    return (
        <AuthenticatedLayout header="Chart of Accounts">
            <PageHeader title="Chart of Accounts" description="Manage financial accounts" actions={<Link href="/accounting/chart-of-accounts/create"><Button>+ Add Account</Button></Link>} />
            <DataTable columns={columns} data={accounts} />
        </AuthenticatedLayout>
    );
}
