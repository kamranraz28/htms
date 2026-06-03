import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { DataTable } from '@/Components/ui/DataTable';
import { formatCurrency } from '@/Lib/utils';

export default function VatReport({ data = [] }) {
    const columns = [
        { header: 'Period', accessor: 'period', sortable: true },
        { header: 'Sales', accessor: 'sales', cell: (row) => formatCurrency(row.sales) },
        { header: 'Tax Rate', accessor: 'tax_rate', cell: (row) => `${row.tax_rate}%` },
        { header: 'Tax Amount', accessor: 'tax_amount', cell: (row) => formatCurrency(row.tax_amount) },
        { header: 'Input Tax', accessor: 'input_tax', cell: (row) => formatCurrency(row.input_tax || 0) },
        { header: 'Net Payable', accessor: 'net_payable', cell: (row) => formatCurrency((row.tax_amount || 0) - (row.input_tax || 0)) },
    ];

    return (
        <AuthenticatedLayout header="VAT Report">
            <PageHeader title="VAT / GST Report" description="Tax summary by period" />
            <div className="grid gap-4 sm:grid-cols-3 mb-6">
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-amber-600">{formatCurrency(data.reduce((s, r) => s + Number(r.tax_amount || 0), 0))}</p><p className="text-xs text-gray-500">Total Output Tax</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-blue-600">{formatCurrency(data.reduce((s, r) => s + Number(r.input_tax || 0), 0))}</p><p className="text-xs text-gray-500">Total Input Tax</p></CardContent></Card>
                <Card glass><CardContent className="p-4 text-center"><p className="text-2xl font-bold text-emerald-600">{formatCurrency(data.reduce((s, r) => s + Number(r.tax_amount || 0) - Number(r.input_tax || 0), 0))}</p><p className="text-xs text-gray-500">Net Payable</p></CardContent></Card>
            </div>
            <DataTable columns={columns} data={data} searchable={false} />
        </AuthenticatedLayout>
    );
}
