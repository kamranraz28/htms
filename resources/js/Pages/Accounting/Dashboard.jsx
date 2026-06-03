import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import RevenueChart from '@/Components/Charts/RevenueChart';
import BarChart from '@/Components/Charts/BarChart';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Total Revenue', value: formatCurrency(1250000), subtitle: 'This month', icon: 'revenue', trend: 75, trendValue: 18, color: 'emerald' },
    { title: 'Expenses', value: formatCurrency(780000), subtitle: 'This month', icon: 'bookings', trend: 62, trendValue: 5, color: 'red' },
    { title: 'Net Profit', value: formatCurrency(470000), subtitle: '37.6% margin', icon: 'checkins', trend: 70, trendValue: 25, color: 'amber' },
    { title: 'Pending Invoices', value: '15', subtitle: formatCurrency(180000), icon: 'occupancy', trend: 30, trendValue: -10, color: 'blue' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="Accounting Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Monthly Revenue</CardTitle></CardHeader>
                        <CardContent><RevenueChart data={[
                            { label: 'Jan', revenue: 850000 }, { label: 'Feb', revenue: 920000 },
                            { label: 'Mar', revenue: 980000 }, { label: 'Apr', revenue: 1050000 },
                            { label: 'May', revenue: 1100000 }, { label: 'Jun', revenue: 1250000 },
                        ]} height={250} /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Expense Categories</CardTitle></CardHeader>
                        <CardContent><BarChart data={[
                            { label: 'Salary', value: 350000, color: '#d4a853' }, { label: 'Supplies', value: 180000, color: '#3b82f6' },
                            { label: 'Utilities', value: 95000, color: '#22c55e' }, { label: 'Maintenance', value: 75000, color: '#f97316' },
                            { label: 'Marketing', value: 50000, color: '#8b5cf6' }, { label: 'Other', value: 30000, color: '#ef4444' },
                        ]} height={250} showValues /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
