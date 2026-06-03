import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { formatDate } from '@/Lib/utils';

export default function Index({ backups = [] }) {
    const columns = [
        { header: 'File Name', accessor: 'filename', sortable: true },
        { header: 'Size', accessor: 'size', cell: (row) => row.size ? `${(row.size / 1024 / 1024).toFixed(2)} MB` : '-' },
        { header: 'Created', accessor: 'created_at', cell: (row) => formatDate(row.created_at) },
        { header: 'Status', accessor: 'status', cell: (row) => <Badge variant={row.status === 'completed' ? 'success' : 'secondary'}>{row.status}</Badge> },
    ];

    return (
        <AuthenticatedLayout header="Backup Management">
            <PageHeader title="Backups" description="Manage database and file backups" actions={<Button>Create Backup</Button>} />
            <div className="grid gap-6 lg:grid-cols-4 mb-6">
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-amber-600">{backups.length}</p><p className="text-xs text-gray-500">Total Backups</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-emerald-600">Daily</p><p className="text-xs text-gray-500">Schedule</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-blue-600">15 GB</p><p className="text-xs text-gray-500">Total Size</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-green-600">Active</p><p className="text-xs text-gray-500">Status</p></CardContent></Card>
            </div>
            <DataTable columns={columns} data={backups} searchable={false} />
        </AuthenticatedLayout>
    );
}
