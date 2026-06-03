import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Select } from '@/Components/ui/Select';
import { Button } from '@/Components/ui/Button';

export default function Form({ user = null, roles = [] }) {
    const isEdit = !!user;
    const { data, setData, errors, processing, post, put } = useForm({
        name: user?.name || '',
        email: user?.email || '',
        password: '',
        password_confirmation: '',
        roles: user?.roles?.map((r) => r.id) || [],
        is_active: user?.is_active ?? true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('admin.users.update', user.id));
        } else {
            post(route('admin.users.store'));
        }
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit User' : 'Create User'}>
            <form onSubmit={handleSubmit} className="max-w-2xl mx-auto">
                <Card glass>
                    <CardHeader>
                        <CardTitle>{isEdit ? 'Edit User' : 'Add New User'}</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Full Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Email" type="email" required value={data.email} onChange={(e) => setData('email', e.target.value)} error={errors.email} />
                        <Input label="Password" type="password" value={data.password} onChange={(e) => setData('password', e.target.value)} error={errors.password} placeholder={isEdit ? 'Leave blank to keep current' : ''} />
                        <Input label="Confirm Password" type="password" value={data.password_confirmation} onChange={(e) => setData('password_confirmation', e.target.value)} />
                        <Select label="Role" options={roles.map((r) => ({ value: String(r.id), label: r.name }))} value={String(data.roles?.[0] || '')} onChange={(e) => setData('roles', [parseInt(e.target.value)])} />
                        <Select label="Status" options={[{ value: '1', label: 'Active' }, { value: '0', label: 'Inactive' }]} value={data.is_active ? '1' : '0'} onChange={(e) => setData('is_active', e.target.value === '1')} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update User' : 'Create User'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
