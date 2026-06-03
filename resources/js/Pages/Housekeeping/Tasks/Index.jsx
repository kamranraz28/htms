import { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Dialog, DialogTitle } from '@/Components/ui/Dialog';

export default function Index({ tasks = [] }) {
    const [deleteId, setDeleteId] = useState(null);

    const handleDelete = () => {
        if (!deleteId) return;
        router.delete(`/housekeeping/tasks/${deleteId}`, {
            preserveScroll: true,
            onSuccess: () => setDeleteId(null),
        });
    };

    const columns = [
        { header: 'Room', accessor: 'room_number', cell: (row) => row.room?.number || row.room?.room_number || '-' },
        { header: 'Task', accessor: 'task_type', cell: (row) => <span className="capitalize">{row.task_type?.replace(/_/g, ' ')}</span> },
        { header: 'Description', accessor: 'description', cell: (row) => row.description || '-' },
        { header: 'Assigned To', accessor: 'assigned_to_name', cell: (row) => row.assigned_to?.name || '-' },
        { header: 'Priority', accessor: 'priority', sortable: true, cell: (row) => (
            <span className={`capitalize text-xs font-medium ${row.priority === 'urgent' || row.priority === 'high' ? 'text-red-600' : row.priority === 'medium' ? 'text-amber-600' : 'text-blue-600'}`}>{row.priority}</span>
        )},
        { header: 'Status', accessor: 'status', cell: (row) => <StatusBadge status={row.status || 'pending'} /> },
        { header: 'Scheduled', accessor: 'scheduled_date', cell: (row) => row.scheduled_date || '-' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/housekeeping/tasks/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">Edit</Button>
                </Link>
                <Button variant="ghost" size="sm" onClick={() => setDeleteId(row.id)}>Delete</Button>
            </div>
        )},
    ];

    return (
        <AuthenticatedLayout header="Housekeeping Tasks">
            <PageHeader title="Tasks" description="Manage housekeeping tasks" actions={<Link href="/housekeeping/tasks/create"><Button>+ Add Task</Button></Link>} />
            <DataTable columns={columns} data={tasks} searchPlaceholder="Search tasks..." />

            <Dialog open={!!deleteId} onClose={() => setDeleteId(null)}>
                <DialogTitle>Delete Task</DialogTitle>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">Are you sure? This action cannot be undone.</p>
                <div className="mt-6 flex justify-end gap-3">
                    <Button variant="outline" onClick={() => setDeleteId(null)}>Cancel</Button>
                    <Button variant="destructive" onClick={handleDelete}>Delete</Button>
                </div>
            </Dialog>
        </AuthenticatedLayout>
    );
}
