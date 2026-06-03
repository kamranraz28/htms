import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import OccupancyChart from '@/Components/Charts/OccupancyChart';
import RevenueChart from '@/Components/Charts/RevenueChart';
import BookingTrendsChart from '@/Components/Charts/BookingTrendsChart';
import PieChart from '@/Components/Charts/PieChart';
import BarChart from '@/Components/Charts/BarChart';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Occupancy Rate', value: '82%', subtitle: 'Year to date', icon: 'occupancy', trend: 82, trendValue: 8, color: 'amber' },
    { title: 'Total Revenue', value: formatCurrency(4500000), subtitle: 'FY 2025-26', icon: 'revenue', trend: 75, trendValue: 22, color: 'emerald' },
    { title: 'Avg Daily Rate', value: formatCurrency(5200), subtitle: 'Per room', icon: 'checkins', trend: 65, trendValue: 5, color: 'blue' },
    { title: 'RevPAR', value: formatCurrency(4264), subtitle: 'Revenue per available room', icon: 'guests', trend: 70, trendValue: 12, color: 'purple' },
];

const monthlyOccupancy = [
    { label: 'Jan', value: 72 }, { label: 'Feb', value: 78 }, { label: 'Mar', value: 85 },
    { label: 'Apr', value: 90 }, { label: 'May', value: 88 }, { label: 'Jun', value: 82 },
    { label: 'Jul', value: 75 }, { label: 'Aug', value: 70 }, { label: 'Sep', value: 80 },
    { label: 'Oct', value: 87 }, { label: 'Nov', value: 92 }, { label: 'Dec', value: 95 },
];

const revenueByDept = [
    { label: 'Rooms', value: 2500000, color: '#d4a853' },
    { label: 'F&B', value: 1200000, color: '#22c55e' },
    { label: 'Banquet', value: 500000, color: '#3b82f6' },
    { label: 'Spa', value: 200000, color: '#8b5cf6' },
    { label: 'Other', value: 100000, color: '#f97316' },
];

const monthlyRevenue = [
    { label: 'Jan', revenue: 320000 }, { label: 'Feb', revenue: 350000 },
    { label: 'Mar', revenue: 380000 }, { label: 'Apr', revenue: 420000 },
    { label: 'May', revenue: 400000 }, { label: 'Jun', revenue: 380000 },
    { label: 'Jul', revenue: 350000 }, { label: 'Aug', revenue: 320000 },
    { label: 'Sep', revenue: 370000 }, { label: 'Oct', revenue: 410000 },
    { label: 'Nov', revenue: 450000 }, { label: 'Dec', revenue: 480000 },
];

export default function Executive({ data = {} }) {
    return (
        <AuthenticatedLayout header="Executive Dashboard">
            <PageHeader title="Executive Dashboard" description="High-level business performance overview" />
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Occupancy Trend</CardTitle></CardHeader>
                        <CardContent><OccupancyChart data={monthlyOccupancy} height={250} /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Revenue Trend</CardTitle></CardHeader>
                        <CardContent><RevenueChart data={monthlyRevenue} height={250} /></CardContent>
                    </Card>
                </div>
                <div className="grid gap-6 lg:grid-cols-3">
                    <Card glass><CardHeader><CardTitle>Revenue by Department</CardTitle></CardHeader>
                        <CardContent><PieChart data={revenueByDept} size={200} /></CardContent>
                    </Card>
                    <Card glass className="lg:col-span-2">
                        <CardHeader><CardTitle>Booking & Revenue Trends</CardTitle></CardHeader>
                        <CardContent>
                            <BookingTrendsChart data={[
                                { label: 'Jan', bookings: 85, revenue: 320000 }, { label: 'Feb', bookings: 92, revenue: 350000 },
                                { label: 'Mar', bookings: 105, revenue: 380000 }, { label: 'Apr', bookings: 120, revenue: 420000 },
                                { label: 'May', bookings: 115, revenue: 400000 }, { label: 'Jun', bookings: 98, revenue: 380000 },
                            ]} height={250} />
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
