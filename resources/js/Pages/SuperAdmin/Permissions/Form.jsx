import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';

export default function Form({ permission = null }) {
    const isEdit = !!permission;
    const { data, setData, errors, processing, post, put } = useForm({
        name: permission?.name || '',
        guard_name: permission?.guard_name || 'web',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('admin.permissions.update', permission.id));
        } else {
            post(route('admin.permissions.store'));
        }
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Permission' : 'Create Permission'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader>
                        <CardTitle>{isEdit ? 'Edit Permission' : 'Create New Permission'}</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Permission Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} placeholder="e.g. users.create" />
                        <Input label="Guard Name" value={data.guard_name} onChange={(e) => setData('guard_name', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update Permission' : 'Create Permission'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
