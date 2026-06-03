import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Textarea } from '@/Components/ui/Textarea';
import { Button } from '@/Components/ui/Button';

export default function Form({ account = null }) {
    const isEdit = !!account;
    const { data, setData, errors, processing, post, put } = useForm({
        code: account?.code || '',
        name: account?.name || '',
        type: account?.type || 'asset',
        parent_id: account?.parent_id || '',
        status: account?.status || 'active',
        description: account?.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) put(route('accounting.chart-of-accounts.update', account.id));
        else post(route('accounting.chart-of-accounts.store'));
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Account' : 'Add Account'}>
            <form onSubmit={handleSubmit} className="max-w-lg mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>{isEdit ? 'Edit Account' : 'New Account'}</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Account Code" value={data.code} onChange={(e) => setData('code', e.target.value)} error={errors.code} />
                        <Input label="Account Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Select label="Type" options={[{ value: 'asset', label: 'Asset' }, { value: 'liability', label: 'Liability' }, { value: 'equity', label: 'Equity' }, { value: 'income', label: 'Income' }, { value: 'expense', label: 'Expense' }]} value={data.type} onChange={(e) => setData('type', e.target.value)} />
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
