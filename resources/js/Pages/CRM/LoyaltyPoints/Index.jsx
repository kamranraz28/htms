import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { formatDate } from '@/Lib/utils';

export default function Index({ points = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || '-' },
        { header: 'Points', accessor: 'points' },
        { header: 'Type', accessor: 'type', sortable: true, cell: (row) => (
            <span className={`capitalize ${row.type === 'earned' ? 'text-emerald-600' : 'text-red-600'}`}>{row.type}</span>
        )},
        { header: 'Reference', accessor: 'reference' },
        { header: 'Date', accessor: 'created_at', cell: (row) => formatDate(row.created_at, 'short') },
    ];

    return (
        <AuthenticatedLayout header="Loyalty Points">
            <PageHeader title="Points Management" description="Track guest loyalty points" />
            <DataTable columns={columns} data={points} />
        </AuthenticatedLayout>
    );
}
