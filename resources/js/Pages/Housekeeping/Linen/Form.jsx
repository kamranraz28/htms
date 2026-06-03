import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ item = null, properties = [] }) {
    const isEdit = !!item;
    const { data, setData, errors, processing, post, put } = useForm({
        property_id: item?.property_id || '',
        code: item?.code || '',
        name: item?.name || '',
        type: item?.type || '',
        quantity: item?.quantity || 0,
        available: item?.available ?? item?.quantity ?? 0,
        damaged: item?.damaged || 0,
        lost: item?.lost || 0,
        unit_cost: item?.unit_cost || '',
        replacement_cost: item?.replacement_cost || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('housekeeping.linen.update', item.id));
        else post(route('housekeeping.linen.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Linen' : 'New Linen'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Linen Item' : 'Add Linen Item'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        {!isEdit && (
                            <Select label="Property" options={properties.map((p) => ({ value: p.id, label: p.name }))} value={data.property_id} onChange={(e) => setData('property_id', e.target.value)} placeholder="Select property" error={errors.property_id} />
                        )}
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                            <Input label="Code" value={data.code} onChange={(e) => setData('code', e.target.value)} error={errors.code} />
                        </div>
                        <Input label="Type" required value={data.type} onChange={(e) => setData('type', e.target.value)} placeholder="e.g. bed_sheet, towel, pillow_case" error={errors.type} />
                        <div className="grid gap-4 sm:grid-cols-4">
                            <Input label="Total Qty" type="number" min="0" required value={data.quantity} onChange={(e) => setData('quantity', e.target.value)} error={errors.quantity} />
                            <Input label="Available" type="number" min="0" value={data.available} onChange={(e) => setData('available', e.target.value)} error={errors.available} />
                            <Input label="Damaged" type="number" min="0" value={data.damaged} onChange={(e) => setData('damaged', e.target.value)} error={errors.damaged} />
                            <Input label="Lost" type="number" min="0" value={data.lost} onChange={(e) => setData('lost', e.target.value)} error={errors.lost} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Unit Cost" type="number" step="0.01" min="0" value={data.unit_cost} onChange={(e) => setData('unit_cost', e.target.value)} error={errors.unit_cost} />
                            <Input label="Replacement Cost" type="number" step="0.01" min="0" value={data.replacement_cost} onChange={(e) => setData('replacement_cost', e.target.value)} error={errors.replacement_cost} />
                        </div>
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
