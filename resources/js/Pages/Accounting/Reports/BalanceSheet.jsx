import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { formatCurrency } from '@/Lib/utils';

export default function BalanceSheet({ data = {} }) {
    return (
        <AuthenticatedLayout header="Balance Sheet">
            <PageHeader title="Balance Sheet" description="As of {data.as_of_date || new Date().toLocaleDateString()}" />
            <div className="grid gap-6 lg:grid-cols-2">
                <Card glass>
                    <CardHeader><CardTitle>Assets</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        {data.assets?.map((a, i) => (
                            <div key={i} className="flex justify-between text-sm"><span>{a.name}</span><span>{formatCurrency(a.amount)}</span></div>
                        ))}
                        <div className="flex justify-between border-t pt-2 font-bold text-lg"><span>Total Assets</span><span className="text-amber-600">{formatCurrency(data.total_assets || 0)}</span></div>
                    </CardContent>
                </Card>
                <div className="space-y-6">
                    <Card glass><CardHeader><CardTitle>Liabilities</CardTitle></CardHeader>
                        <CardContent className="space-y-2">
                            {data.liabilities?.map((l, i) => (
                                <div key={i} className="flex justify-between text-sm"><span>{l.name}</span><span>{formatCurrency(l.amount)}</span></div>
                            ))}
                            <div className="flex justify-between border-t pt-2 font-bold"><span>Total Liabilities</span><span>{formatCurrency(data.total_liabilities || 0)}</span></div>
                        </CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Equity</CardTitle></CardHeader>
                        <CardContent className="space-y-2">
                            {data.equity?.map((e, i) => (
                                <div key={i} className="flex justify-between text-sm"><span>{e.name}</span><span>{formatCurrency(e.amount)}</span></div>
                            ))}
                            <div className="flex justify-between border-t pt-2 font-bold"><span>Total Equity</span><span>{formatCurrency(data.total_equity || 0)}</span></div>
                        </CardContent>
                    </Card>
                    <Card glass className="border-amber-500">
                        <CardContent className="p-4 flex justify-between text-lg font-bold">
                            <span>Liabilities + Equity</span>
                            <span className="text-amber-600">{formatCurrency((data.total_liabilities || 0) + (data.total_equity || 0))}</span>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
