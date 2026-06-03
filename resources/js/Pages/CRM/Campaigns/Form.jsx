import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ campaign = null }) {
    const isEdit = !!campaign;
    const { data, setData, errors, processing, post, put } = useForm({
        name: campaign?.name || '',
        type: campaign?.type || 'email',
        start_date: campaign?.start_date || '',
        end_date: campaign?.end_date || '',
        budget: campaign?.budget || 0,
        status: campaign?.status || 'draft',
        description: campaign?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('crm.campaigns.update', campaign.id));
        else post(route('crm.campaigns.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Campaign' : 'Create Campaign'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Campaign' : 'Create Campaign'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Campaign Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Select label="Type" options={[{ value: 'email', label: 'Email' }, { value: 'sms', label: 'SMS' }, { value: 'social', label: 'Social Media' }, { value: 'in_house', label: 'In-House' }]} value={data.type} onChange={(e) => setData('type', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Start Date" type="date" value={data.start_date} onChange={(e) => setData('start_date', e.target.value)} />
                            <Input label="End Date" type="date" value={data.end_date} onChange={(e) => setData('end_date', e.target.value)} />
                        </div>
                        <Input label="Budget" type="number" value={data.budget} onChange={(e) => setData('budget', e.target.value)} />
                        <Select label="Status" options={[{ value: 'draft', label: 'Draft' }, { value: 'active', label: 'Active' }, { value: 'paused', label: 'Paused' }, { value: 'completed', label: 'Completed' }]} value={data.status} onChange={(e) => setData('status', e.target.value)} />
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
