import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { formatDateTime } from '@/Lib/utils';

export default function Index({ logs = [] }) {
    const columns = [
        { header: 'Time', accessor: 'created_at', cell: (row) => formatDateTime(row.created_at) },
        { header: 'User', accessor: 'user_name', cell: (row) => row.user?.name || row.user_name || 'System' },
        { header: 'Action', accessor: 'action', sortable: true },
        { header: 'Description', accessor: 'description', cell: (row) => (
            <span className="text-sm text-gray-600 dark:text-gray-400">{row.description}</span>
        )},
        { header: 'IP', accessor: 'ip_address' },
        { header: 'Type', accessor: 'log_type', cell: (row) => (
            <Badge variant={row.log_type === 'error' ? 'destructive' : row.log_type === 'warning' ? 'warning' : 'default'}>
                {row.log_type || 'info'}
            </Badge>
        )},
    ];

    return (
        <AuthenticatedLayout header="Activity Logs">
            <PageHeader title="Activity Logs" description="Track all system activities" />
            <DataTable columns={columns} data={logs} searchPlaceholder="Search logs..." />
        </AuthenticatedLayout>
    );
}
