import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import RevenueChart from '@/Components/Charts/RevenueChart';
import { formatCurrency } from '@/Lib/utils';

export default function Dashboard({ stats = {}, popularItems = [], hourlyRevenue = [] }) {
    const metrics = [
        { title: 'Total Orders Today', value: String(stats.total_orders_today ?? 0), subtitle: 'Current shift', icon: 'bookings', trend: 60, trendValue: 15, color: 'amber' },
        { title: 'Revenue Today', value: formatCurrency(stats.revenue_today ?? 0), subtitle: 'Food & Beverages', icon: 'revenue', trend: 70, trendValue: 22, color: 'emerald' },
        { title: 'Active Tables', value: stats.active_tables ?? '0/0', subtitle: (stats.occupancy_pct ?? 0) + '% occupancy', icon: 'occupancy', trend: stats.occupancy_pct ?? 0, trendValue: 5, color: 'blue' },
        { title: 'Avg Order Value', value: formatCurrency(stats.avg_order_value ?? 0), subtitle: 'Per table', icon: 'checkins', trend: 65, trendValue: 8, color: 'purple' },
    ];

    return (
        <AuthenticatedLayout header="Restaurant Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass>
                        <CardHeader><CardTitle>Popular Menu Items</CardTitle></CardHeader>
                        <CardContent><BarChart data={popularItems.length ? popularItems : [{ label: 'No data', value: 1, color: '#d4a853' }]} height={220} horizontal showValues /></CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader><CardTitle>Hourly Revenue</CardTitle></CardHeader>
                        <CardContent>
                            <RevenueChart data={hourlyRevenue.length ? hourlyRevenue : [{ label: 'No data', revenue: 0 }]} height={220} />
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
