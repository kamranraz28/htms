import { Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Button } from '@/Components/ui/Button';
import { StatusBadge } from '@/Components/ui/StatusBadge';

export default function Show({ task }) {
    if (!task) return null;

    return (
        <AuthenticatedLayout header="Task Detail">
            <div className="max-w-3xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <CardTitle>Task #{task.id}</CardTitle>
                            <StatusBadge status={task.status || 'pending'} />
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <p className="text-sm text-gray-500">Room</p>
                                <p className="font-medium">{task.room?.number || task.room?.room_number || '-'}</p>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Task Type</p>
                                <p className="font-medium capitalize">{task.task_type?.replace(/_/g, ' ')}</p>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Priority</p>
                                <p className={`font-medium capitalize ${task.priority === 'urgent' || task.priority === 'high' ? 'text-red-600' : task.priority === 'medium' ? 'text-amber-600' : 'text-blue-600'}`}>{task.priority}</p>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Assigned To</p>
                                <p className="font-medium">{task.assigned_to?.name || 'Unassigned'}</p>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Scheduled Date</p>
                                <p className="font-medium">{task.scheduled_date || '-'}</p>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Created By</p>
                                <p className="font-medium">{task.created_by?.name || '-'}</p>
                            </div>
                        </div>
                        {task.description && (
                            <div>
                                <p className="text-sm text-gray-500">Description</p>
                                <p className="mt-1">{task.description}</p>
                            </div>
                        )}
                        {task.notes && (
                            <div>
                                <p className="text-sm text-gray-500">Notes</p>
                                <p className="mt-1">{task.notes}</p>
                            </div>
                        )}
                    </CardContent>
                </Card>
                <div className="flex justify-end gap-3">
                    <Link href={`/housekeeping/tasks/${task.id}/edit`}>
                        <Button variant="outline">Edit Task</Button>
                    </Link>
                    <Link href="/housekeeping/tasks">
                        <Button variant="ghost">Back to Tasks</Button>
                    </Link>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
