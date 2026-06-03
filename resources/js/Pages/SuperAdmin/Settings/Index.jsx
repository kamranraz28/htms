import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';
import { useForm } from '@inertiajs/react';

export default function Index({ settings = {} }) {
    const { data, setData, processing, put } = useForm({
        app_name: settings.app_name || 'SKS INN Resort ERP',
        app_url: settings.app_url || '',
        timezone: settings.timezone || 'Asia/Kolkata',
        currency: settings.currency || 'INR',
        tax_rate: settings.tax_rate || 18,
        check_in_time: settings.check_in_time || '14:00',
        check_out_time: settings.check_out_time || '12:00',
        maintenance_mode: settings.maintenance_mode || false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('super-admin.settings.update'));
    };

    return (
        <AuthenticatedLayout header="System Settings">
            <PageHeader title="Settings" description="Configure system settings" />
            <form onSubmit={handleSubmit} className="max-w-2xl space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>General</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Application Name" value={data.app_name} onChange={(e) => setData('app_name', e.target.value)} />
                        <Input label="Application URL" value={data.app_url} onChange={(e) => setData('app_url', e.target.value)} />
                        <Input label="Timezone" value={data.timezone} onChange={(e) => setData('timezone', e.target.value)} />
                        <Input label="Currency" value={data.currency} onChange={(e) => setData('currency', e.target.value)} />
                    </CardContent>
                </Card>
                <Card glass>
                    <CardHeader><CardTitle>Property Operations</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Default Tax Rate (%)" type="number" value={data.tax_rate} onChange={(e) => setData('tax_rate', e.target.value)} />
                        <div className="grid gap-4 sm:grid-cols-2">
                            <Input label="Check-in Time" type="time" value={data.check_in_time} onChange={(e) => setData('check_in_time', e.target.value)} />
                            <Input label="Check-out Time" type="time" value={data.check_out_time} onChange={(e) => setData('check_out_time', e.target.value)} />
                        </div>
                    </CardContent>
                    <div className="flex items-center justify-end border-t border-gray-200 p-6 dark:border-gray-800">
                        <Button type="submit" disabled={processing}>Save Settings</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
