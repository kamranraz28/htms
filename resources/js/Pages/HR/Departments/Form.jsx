import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ department = null, properties = [], branches = [] }) {
    const isEdit = !!department;
    const { data, setData, errors, processing, post, put } = useForm({
        property_id: department?.property_id || (properties[0]?.id || ''),
        branch_id: department?.branch_id || '',
        name: department?.name || '',
        code: department?.code || '',
        is_active: department?.is_active ?? true,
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
                        <div className="grid gap-4 sm:grid-cols-2">
                            {properties.length > 0 && <Select label="Property" required options={properties.map((p) => ({ value: p.id, label: p.name }))} value={data.property_id} onChange={(e) => setData('property_id', e.target.value)} error={errors.property_id} />}
                            {branches.length > 0 && <Select label="Branch" options={branches.map((b) => ({ value: b.id, label: b.name }))} value={data.branch_id} onChange={(e) => setData('branch_id', e.target.value)} />}
                        </div>
                        <Input label="Department Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Code" value={data.code} onChange={(e) => setData('code', e.target.value)} error={errors.code} />
                        <label className="flex items-center gap-2 text-sm"><input type="checkbox" checked={data.is_active} onChange={(e) => setData('is_active', e.target.checked)} className="rounded border-gray-300" /> Active</label>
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
