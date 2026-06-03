import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ department = null }) {
    const isEdit = !!department;
    const { data, setData, errors, processing, post, put } = useForm({
        name: department?.name || '',
        code: department?.code || '',
        status: department?.status || 'active',
        description: department?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('hr.departments.update', department.id));
        else post(route('hr.departments.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Department' : 'Add Department'}>
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Department' : 'Add Department'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Department Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Code" value={data.code} onChange={(e) => setData('code', e.target.value)} />
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update' : 'Create'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
