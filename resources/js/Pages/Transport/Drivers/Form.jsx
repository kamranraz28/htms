import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ driver = null }) {
    const isEdit = !!driver;
    const { data, setData, errors, processing, post, put } = useForm({
        name: driver?.name || '',
        license_number: driver?.license_number || '',
        phone: driver?.phone || '',
        email: driver?.email || '',
        status: driver?.status || 'available',
        address: driver?.address || '',
        notes: driver?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('transport.drivers.update', driver.id));
        else post(route('transport.drivers.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Driver' : 'Add Driver'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Driver' : 'Add New Driver'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Full Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="License Number" value={data.license_number} onChange={(e) => setData('license_number', e.target.value)} />
                            <Input label="Phone" value={data.phone} onChange={(e) => setData('phone', e.target.value)} error={errors.phone} />
                        </div>
                        <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} />
                        <Select label="Status" options={[{ value: 'available', label: 'Available' }, { value: 'on_duty', label: 'On Duty' }, { value: 'off_duty', label: 'Off Duty' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
                        <Textarea label="Address" value={data.address} onChange={(e) => setData('address', e.target.value)} />
                        <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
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
