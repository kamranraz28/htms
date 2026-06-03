import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';
import { DataTable } from '@/Components/ui/DataTable';
import { useForm } from '@inertiajs/react';

export default function Index({ taxes = [] }) {
    const { data, setData, processing, post } = useForm({
        name: '',
        rate: 0,
        type: 'gst',
    });

    const columns = [
        { header: 'Name', accessor: 'name', sortable: true },
        { header: 'Rate (%)', accessor: 'rate', cell: (row) => `${row.rate}%` },
        { header: 'Type', accessor: 'type', cell: (row) => row.type?.toUpperCase() || '-' },
        { header: 'Status', accessor: 'status', cell: (row) => row.status || 'active' },
    ];

    return (
        <AuthenticatedLayout header="Tax Settings">
            <PageHeader title="Tax Settings" description="Configure tax rates" />
            <div className="grid gap-6 lg:grid-cols-2">
                <Card glass>
                    <CardHeader><CardTitle>Add Tax Rate</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <Input label="Tax Name" value={data.name} onChange={(e) => setData('name', e.target.value)} placeholder="e.g., GST 18%" />
                        <Input label="Rate (%)" type="number" step="0.01" value={data.rate} onChange={(e) => setData('rate', e.target.value)} />
                        <Button onClick={() => post(route('super-admin.tax-settings.store'))} disabled={processing}>Add Tax</Button>
                    </CardContent>
                </Card>
                <Card glass>
                    <CardHeader><CardTitle>Current Tax Rates</CardTitle></CardHeader>
                    <CardContent>
                        <DataTable columns={columns} data={taxes} searchable={false} />
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
