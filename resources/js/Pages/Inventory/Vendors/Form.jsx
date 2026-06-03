import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ vendor = null }) {
    const isEdit = !!vendor;
    const { data, setData, errors, processing, post, put } = useForm({
        name: vendor?.name || '',
        contact_person: vendor?.contact_person || '',
        email: vendor?.email || '',
        phone: vendor?.phone || '',
        gst_no: vendor?.gst_no || '',
        address: vendor?.address || '',
        city: vendor?.city || '',
        state: vendor?.state || '',
        status: vendor?.status || 'active',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('inventory.vendors.update', vendor.id));
        else post(route('inventory.vendors.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Vendor' : 'Add Vendor'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Vendor' : 'Add New Vendor'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Vendor Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Contact Person" value={data.contact_person} onChange={(e) => setData('contact_person', e.target.value)} />
                            <Input label="GST No" value={data.gst_no} onChange={(e) => setData('gst_no', e.target.value)} />
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                            <Input label="Phone" value={data.phone} onChange={(e) => setData('phone', e.target.value)} />
                        </div>
                        <Textarea label="Address" value={data.address} onChange={(e) => setData('address', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="City" value={data.city} onChange={(e) => setData('city', e.target.value)} />
                            <Input label="State" value={data.state} onChange={(e) => setData('state', e.target.value)} />
                        </div>
                        <Select label="Status" options={[{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
