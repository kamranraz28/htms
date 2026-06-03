import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ asset = null }) {
    const isEdit = !!asset;
    const { data, setData, errors, processing, post, put } = useForm({
        name: asset?.name || '',
        category: asset?.category || '',
        purchase_price: asset?.purchase_price || 0,
        purchase_date: asset?.purchase_date || '',
        useful_life: asset?.useful_life || 5,
        salvage_value: asset?.salvage_value || 0,
        status: asset?.status || 'active',
        location: asset?.location || '',
        description: asset?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('accounting.fixed-assets.update', asset.id));
        else post(route('accounting.fixed-assets.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Asset' : 'Add Asset'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Fixed Asset' : 'Add Fixed Asset'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Asset Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Category" value={data.category} onChange={(e) => setData('category', e.target.value)} />
                            <Input label="Location" value={data.location} onChange={(e) => setData('location', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Purchase Price" type="number" value={data.purchase_price} onChange={(e) => setData('purchase_price', e.target.value)} />
                            <Input label="Purchase Date" type="date" value={data.purchase_date} onChange={(e) => setData('purchase_date', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Useful Life (years)" type="number" value={data.useful_life} onChange={(e) => setData('useful_life', e.target.value)} />
                            <Input label="Salvage Value" type="number" value={data.salvage_value} onChange={(e) => setData('salvage_value', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'disposed', label: 'Disposed' }, { value: 'maintenance', label: 'Under Maintenance' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
