import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { formatCurrency } from '@/Lib/utils';

export default function ProfitLoss({ data = {} }) {
    const netIncome = (data.total_revenue || 0) - (data.total_expenses || 0);
    return (
        <AuthenticatedLayout header="Profit & Loss">
            <PageHeader title="Profit & Loss Statement" description="For the period ending {data.period || new Date().toLocaleDateString()}" />
            <div className="grid gap-6 lg:grid-cols-2">
                <Card glass><CardHeader><CardTitle>Revenue</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        {data.revenues?.map((r, i) => (
                            <div key={i} className="flex justify-between text-sm"><span>{r.name}</span><span>{formatCurrency(r.amount)}</span></div>
                        ))}
                        <div className="flex justify-between border-t pt-2 font-bold"><span>Total Revenue</span><span className="text-emerald-600">{formatCurrency(data.total_revenue || 0)}</span></div>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Expenses</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        {data.expenses?.map((e, i) => (
                            <div key={i} className="flex justify-between text-sm"><span>{e.name}</span><span>{formatCurrency(e.amount)}</span></div>
                        ))}
                        <div className="flex justify-between border-t pt-2 font-bold"><span>Total Expenses</span><span className="text-red-600">{formatCurrency(data.total_expenses || 0)}</span></div>
                    </CardContent>
                </Card>
            </div>
            <Card glass className={`mt-6 ${netIncome >= 0 ? 'border-emerald-500' : 'border-red-500'}`}>
                <CardContent className="p-4 flex justify-between text-xl font-bold">
                    <span>Net {netIncome >= 0 ? 'Income' : 'Loss'}</span>
                    <span className={netIncome >= 0 ? 'text-emerald-600' : 'text-red-600'}>{formatCurrency(netIncome)}</span>
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
