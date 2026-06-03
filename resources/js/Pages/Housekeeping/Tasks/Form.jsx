import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ task = null, rooms = [], employees = [], properties = [] }) {
    const isEdit = !!task;
    const { data, setData, errors, processing, post, put } = useForm({
        property_id: task?.property_id || '',
        branch_id: task?.branch_id || '',
        room_id: task?.room_id || '',
        assigned_to: task?.assigned_to || '',
        task_type: task?.task_type || 'cleaning',
        priority: task?.priority || 'medium',
        scheduled_time: task?.scheduled_time || '',
        description: task?.description || '',
        notes: task?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('housekeeping.tasks.update', task.id));
        else post(route('housekeeping.tasks.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Task' : 'New Task'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Task' : 'Create New Task'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        {!isEdit && (
                            <div className="grid gap-4 sm:grid-cols-2">
                                <Select label="Property" options={properties.map((p) => ({ value: p.id, label: p.name }))} value={data.property_id} onChange={(e) => setData('property_id', e.target.value)} placeholder="Select property" error={errors.property_id} />
                                <Select label="Room" options={rooms.map((r) => ({ value: r.id, label: `${r.number || r.room_number} - ${r.room_type?.name || ''}` }))} value={data.room_id} onChange={(e) => setData('room_id', e.target.value)} placeholder="Select room" error={errors.room_id} />
                            </div>
                        )}
                        {isEdit && (
                            <Select label="Room" options={rooms.map((r) => ({ value: r.id, label: `${r.number || r.room_number} - ${r.room_type?.name || ''}` }))} value={data.room_id} onChange={(e) => setData('room_id', e.target.value)} placeholder="Select room" error={errors.room_id} />
                        )}
                        <div className="grid gap-4 sm:grid-cols-3">
                            <Select label="Task Type" options={[
                                { value: 'cleaning', label: 'Cleaning' },
                                { value: 'deep_clean', label: 'Deep Clean' },
                                { value: 'turn_down', label: 'Turn Down' },
                                { value: 'maintenance', label: 'Maintenance' },
                                { value: 'inspection', label: 'Inspection' },
                                { value: 'laundry', label: 'Laundry' },
                                { value: 'other', label: 'Other' },
                            ]} value={data.task_type} onChange={(e) => setData('task_type', e.target.value)} error={errors.task_type} />
                            <Select label="Priority" options={[
                                { value: 'low', label: 'Low' },
                                { value: 'medium', label: 'Medium' },
                                { value: 'high', label: 'High' },
                                { value: 'urgent', label: 'Urgent' },
                            ]} value={data.priority} onChange={(e) => setData('priority', e.target.value)} error={errors.priority} />
                            <Input label="Scheduled Time" type="datetime-local" value={data.scheduled_time} onChange={(e) => setData('scheduled_time', e.target.value)} error={errors.scheduled_time} />
                        </div>
                        <Select label="Assigned To" options={[
                            { value: '', label: 'Unassigned' },
                            ...employees.map((e) => ({ value: e.id, label: e.name })),
                        ]} value={data.assigned_to} onChange={(e) => setData('assigned_to', e.target.value)} error={errors.assigned_to} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} error={errors.description} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} error={errors.notes} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update Task' : 'Create Task'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
