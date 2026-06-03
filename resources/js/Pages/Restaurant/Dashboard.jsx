import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import RevenueChart from '@/Components/Charts/RevenueChart';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Total Orders Today', value: '45', subtitle: 'Current shift', icon: 'bookings', trend: 60, trendValue: 15, color: 'amber' },
    { title: 'Revenue Today', value: formatCurrency(45000), subtitle: 'Food & Beverages', icon: 'revenue', trend: 70, trendValue: 22, color: 'emerald' },
    { title: 'Active Tables', value: '12/20', subtitle: '60% occupancy', icon: 'occupancy', trend: 60, trendValue: 5, color: 'blue' },
    { title: 'Avg Order Value', value: formatCurrency(850), subtitle: 'Per table', icon: 'checkins', trend: 65, trendValue: 8, color: 'purple' },
];

const popularItems = [
    { label: 'Butter Chicken', value: 45, color: '#d4a853' },
    { label: 'Biryani', value: 38, color: '#22c55e' },
    { label: 'Dal Makhani', value: 32, color: '#3b82f6' },
    { label: 'Naan', value: 28, color: '#f97316' },
    { label: 'Gulab Jamun', value: 22, color: '#ef4444' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="Restaurant Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass>
                        <CardHeader><CardTitle>Popular Menu Items</CardTitle></CardHeader>
                        <CardContent><BarChart data={popularItems} height={220} horizontal showValues /></CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader><CardTitle>Hourly Revenue</CardTitle></CardHeader>
                        <CardContent>
                            <RevenueChart data={[
                                { label: '8AM', revenue: 1200 }, { label: '10AM', revenue: 2500 },
                                { label: '12PM', revenue: 8500 }, { label: '2PM', revenue: 6200 },
                                { label: '4PM', revenue: 3500 }, { label: '6PM', revenue: 7800 },
                                { label: '8PM', revenue: 9500 }, { label: '10PM', revenue: 5800 },
                            ]} height={220} />
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
