import { useForm } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

const idTypes = [
    { value: 'aadhar', label: 'Aadhar Card' },
    { value: 'pan', label: 'PAN Card' },
    { value: 'passport', label: 'Passport' },
    { value: 'driving_license', label: "Driver's License" },
    { value: 'voter_id', label: 'Voter ID' },
    { value: 'other', label: 'Other' },
];

const countries = [
    { value: 'IN', label: 'India' },
    { value: 'US', label: 'United States' },
    { value: 'UK', label: 'United Kingdom' },
    { value: 'AE', label: 'UAE' },
    { value: 'SG', label: 'Singapore' },
    { value: 'Other', label: 'Other' },
];

export default function GuestForm({ guest = null, onSubmit }) {
    const isEdit = !!guest;
    const { data, setData, errors, processing, post, put } = useForm({
        name: guest?.name || '',
        email: guest?.email || '',
        phone: guest?.phone || '',
        alternate_phone: guest?.alternate_phone || '',
        id_type: guest?.id_type || '',
        id_number: guest?.id_number || '',
        address: guest?.address || '',
        city: guest?.city || '',
        state: guest?.state || '',
        country: guest?.country || 'IN',
        zip: guest?.zip || '',
        nationality: guest?.nationality || 'Indian',
        company: guest?.company || '',
        notes: guest?.notes || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (onSubmit) {
            onSubmit(data);
        } else if (isEdit) {
            put(route('pms.guests.update', guest.id));
        } else {
            post(route('pms.guests.store'));
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Edit Guest' : 'Add New Guest'}</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Input label="Full Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Email" type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        <Input label="Phone" required value={data.phone} onChange={(e) => setData('phone', e.target.value)} error={errors.phone} />
                        <Input label="Alternate Phone" value={data.alternate_phone} onChange={(e) => setData('alternate_phone', e.target.value)} />
                    </div>

                    <div className="border-t border-gray-200 pt-4 dark:border-gray-800">
                        <h4 className="mb-3 text-sm font-medium text-gray-900 dark:text-white">Identification</h4>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Select label="ID Type" options={idTypes} value={data.id_type} onChange={(e) => setData('id_type', e.target.value)} error={errors.id_type} />
                            <Input label="ID Number" value={data.id_number} onChange={(e) => setData('id_number', e.target.value)} error={errors.id_number} />
                        </div>
                    </div>

                    <div className="border-t border-gray-200 pt-4 dark:border-gray-800">
                        <h4 className="mb-3 text-sm font-medium text-gray-900 dark:text-white">Address</h4>
                        <div className="space-y-4">
                            <Textarea label="Address" value={data.address} onChange={(e) => setData('address', e.target.value)} error={errors.address} />
                            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                <Input label="City" value={data.city} onChange={(e) => setData('city', e.target.value)} />
                                <Input label="State" value={data.state} onChange={(e) => setData('state', e.target.value)} />
                                <Select label="Country" options={countries} value={data.country} onChange={(e) => setData('country', e.target.value)} />
                                <Input label="ZIP Code" value={data.zip} onChange={(e) => setData('zip', e.target.value)} />
                            </div>
                        </div>
                    </div>

                    <div className="border-t border-gray-200 pt-4 dark:border-gray-800">
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Nationality" value={data.nationality} onChange={(e) => setData('nationality', e.target.value)} />
                            <Input label="Company / Organization" value={data.company} onChange={(e) => setData('company', e.target.value)} />
                        </div>
                    </div>

                    <Textarea label="Notes" value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
                </CardContent>
                <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                    <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                    <Button type="submit" disabled={processing}>{isEdit ? 'Update Guest' : 'Create Guest'}</Button>
                </div>
            </Card>
        </form>
    );
}
