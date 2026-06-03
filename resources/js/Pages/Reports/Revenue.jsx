import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import RevenueChart from '@/Components/Charts/RevenueChart';
import BarChart from '@/Components/Charts/BarChart';
import KpiCards from '@/Components/Charts/KpiCards';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Total Revenue', value: formatCurrency(4850000), subtitle: 'FY 2025-26', icon: 'revenue', trend: 80, trendValue: 22, color: 'emerald' },
    { title: 'ADR', value: formatCurrency(5200), subtitle: 'Average Daily Rate', icon: 'occupancy', trend: 65, trendValue: 5, color: 'amber' },
    { title: 'RevPAR', value: formatCurrency(4264), subtitle: 'Revenue Per Available Room', icon: 'checkins', trend: 70, trendValue: 12, color: 'blue' },
    { title: 'GOP', value: '42%', subtitle: 'Gross Operating Profit', icon: 'guests', trend: 42, trendValue: 3, color: 'purple' },
];

export default function Revenue({ data = {} }) {
    return (
        <AuthenticatedLayout header="Revenue Report">
            <PageHeader title="Revenue Report" description="Detailed revenue analysis" />
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <Card glass>
                    <CardHeader><CardTitle>Monthly Revenue Trend</CardTitle></CardHeader>
                    <CardContent><RevenueChart data={[
                        { label: 'Jan', revenue: 320000 }, { label: 'Feb', revenue: 350000 },
                        { label: 'Mar', revenue: 380000 }, { label: 'Apr', revenue: 420000 },
                        { label: 'May', revenue: 400000 }, { label: 'Jun', revenue: 380000 },
                        { label: 'Jul', revenue: 350000 }, { label: 'Aug', revenue: 320000 },
                        { label: 'Sep', revenue: 370000 }, { label: 'Oct', revenue: 410000 },
                        { label: 'Nov', revenue: 450000 }, { label: 'Dec', revenue: 480000 },
                    ]} height={300} /></CardContent>
                </Card>
                <Card glass>
                    <CardHeader><CardTitle>Revenue by Source</CardTitle></CardHeader>
                    <CardContent><BarChart data={[
                        { label: 'Direct', value: 1800000, color: '#d4a853' },
                        { label: 'OTA', value: 1200000, color: '#3b82f6' },
                        { label: 'Corporate', value: 800000, color: '#22c55e' },
                        { label: 'Walk-in', value: 550000, color: '#8b5cf6' },
                        { label: 'Group', value: 500000, color: '#f97316' },
                    ]} height={250} showValues /></CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
