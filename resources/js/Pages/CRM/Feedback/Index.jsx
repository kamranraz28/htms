import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent } from '@/Components/ui/Card';
import { DataTable } from '@/Components/ui/DataTable';
import { formatDate } from '@/Lib/utils';

export default function Index({ feedback = [] }) {
    const columns = [
        { header: 'Guest', accessor: 'guest_name', cell: (row) => row.guest?.name || '-' },
        { header: 'Rating', accessor: 'rating', cell: (row) => (
            <span className="text-amber-500">{'★'.repeat(row.rating)}{'☆'.repeat(5 - row.rating)}</span>
        )},
        { header: 'Category', accessor: 'category' },
        { header: 'Comment', accessor: 'comment', cell: (row) => (
            <span className="text-sm text-gray-600 dark:text-gray-400 truncate block max-w-xs">{row.comment}</span>
        )},
        { header: 'Date', accessor: 'created_at', cell: (row) => formatDate(row.created_at, 'short') },
    ];

    return (
        <AuthenticatedLayout header="Guest Feedback">
            <PageHeader title="Feedback" description="View guest reviews and ratings" />
            <DataTable columns={columns} data={feedback} />
        </AuthenticatedLayout>
    );
}
