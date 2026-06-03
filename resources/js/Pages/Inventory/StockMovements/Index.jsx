import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { formatDate } from '@/Lib/utils';

export default function Index({ movements = [] }) {
    const columns = [
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date || row.created_at) },
        { header: 'Item', accessor: 'item_name', cell: (row) => row.item?.name || '-' },
        { header: 'Type', accessor: 'type', sortable: true, cell: (row) => (
            <span className={`capitalize font-medium ${row.type === 'in' ? 'text-emerald-600' : 'text-red-600'}`}>{row.type === 'in' ? 'IN' : 'OUT'}</span>
        )},
        { header: 'Quantity', accessor: 'quantity' },
        { header: 'Reference', accessor: 'reference' },
        { header: 'Notes', accessor: 'notes' },
    ];

    return (
        <AuthenticatedLayout header="Stock Movements">
            <PageHeader title="Stock Movements" description="Track inventory changes" />
            <DataTable columns={columns} data={movements} />
        </AuthenticatedLayout>
    );
}
