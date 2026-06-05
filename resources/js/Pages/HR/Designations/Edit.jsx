import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Edit({ designation, departments = [] }) {
    const { data, setData, errors, processing, put } = useForm({
        department_id: designation?.department_id || '',
        name: designation?.name || '',
        description: designation?.description || '',
        grade: designation?.grade || '',
        sort_order: designation?.sort_order || 0,
        is_active: designation?.is_active ?? true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('hr.designations.update', designation.id));
    };

    return (
        <AuthenticatedLayout header="Edit Designation">
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Edit Designation</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Select label="Department" required options={departments.map((d) => ({ value: d.id, label: d.name }))} value={data.department_id} onChange={(e) => setData('department_id', e.target.value)} error={errors.department_id} placeholder="Select department" />
                        <Input label="Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Grade" value={data.grade} onChange={(e) => setData('grade', e.target.value)} />
                        <Input label="Sort Order" type="number" value={data.sort_order} onChange={(e) => setData('sort_order', parseInt(e.target.value) || 0)} />
                        <label className="flex items-center gap-2 text-sm"><input type="checkbox" checked={data.is_active} onChange={(e) => setData('is_active', e.target.checked)} className="rounded border-gray-300" /> Active</label>
                        <Textarea label="Description" value={data.description} onChange={(e) => setData('description', e.target.value)} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Update</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
