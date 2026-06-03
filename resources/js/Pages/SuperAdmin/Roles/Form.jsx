import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';

export default function Form({ role = null, permissions = [] }) {
    const isEdit = !!role;
    const { data, setData, errors, processing, post, put } = useForm({
        name: role?.name || '',
        guard_name: role?.guard_name || 'web',
        permissions: role?.permissions?.map((p) => p.id || p.name) || [],
    });

    const togglePermission = (permId) => {
        const current = data.permissions;
        if (current.includes(permId)) {
            setData('permissions', current.filter((id) => id !== permId));
        } else {
            setData('permissions', [...current, permId]);
        }
    };

    const groupedPermissions = permissions.reduce((acc, perm) => {
        const group = perm.group || perm.name?.split('.')[0] || 'general';
        if (!acc[group]) acc[group] = [];
        acc[group].push(perm);
        return acc;
    }, {});

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('admin.roles.update', role.id));
        } else {
            post(route('admin.roles.store'));
        }
    };

    return (
        <AuthenticatedLayout header={isEdit ? 'Edit Role' : 'Create Role'}>
            <form onSubmit={handleSubmit} className="max-w-3xl mx-auto space-y-6">
                <Card glass>
                    <CardHeader>
                        <CardTitle>{isEdit ? 'Edit Role' : 'Create New Role'}</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Role Name" required value={data.name} onChange={(e) => setData('name', e.target.value)} error={errors.name} />
                        <Input label="Guard Name" value={data.guard_name} onChange={(e) => setData('guard_name', e.target.value)} />
                    </CardContent>
                </Card>

                <Card glass>
                    <CardHeader>
                        <CardTitle>Permissions</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-6">
                        {Object.entries(groupedPermissions).map(([group, perms]) => (
                            <div key={group}>
                                <h4 className="mb-2 text-sm font-semibold capitalize text-gray-900 dark:text-white">{group}</h4>
                                <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                    {perms.map((perm) => (
                                        <label key={perm.id || perm.name} className="flex items-center gap-2 rounded-lg border border-gray-200 p-2.5 cursor-pointer hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-900">
                                            <input
                                                type="checkbox"
                                                checked={data.permissions.includes(perm.id || perm.name)}
                                                onChange={() => togglePermission(perm.id || perm.name)}
                                                className="rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900"
                                            />
                                            <span className="text-sm text-gray-700 dark:text-gray-300 capitalize">{perm.name?.replace(/\./g, ' ')}</span>
                                        </label>
                                    ))}
                                </div>
                            </div>
                        ))}
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t border-gray-200 p-6 dark:border-gray-800">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>{isEdit ? 'Update Role' : 'Create Role'}</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}

