import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { DataTable } from '@/Components/ui/DataTable';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Index({ entries = [] }) {
    const columns = [
        { header: 'Date', accessor: 'date', cell: (row) => formatDate(row.date, 'short') },
        { header: 'Reference', accessor: 'reference', cell: (row) => (
            <Link href={`/accounting/journal-entries/${row.id}`} className="text-amber-600 font-medium">{row.reference || `#${row.id}`}</Link>
        )},
        { header: 'Description', accessor: 'description' },
        { header: 'Debit', accessor: 'debit', cell: (row) => formatCurrency(row.debit || 0) },
        { header: 'Credit', accessor: 'credit', cell: (row) => formatCurrency(row.credit || 0) },
    ];

    return (
        <AuthenticatedLayout header="Journal Entries">
            <PageHeader title="Journal Entries" description="Record financial transactions" actions={<Link href="/accounting/journal-entries/create"><Button>+ New Entry</Button></Link>} />
            <DataTable columns={columns} data={entries} />
        </AuthenticatedLayout>
    );
}
