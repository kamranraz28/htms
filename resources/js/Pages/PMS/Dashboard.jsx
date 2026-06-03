import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import OccupancyChart from '@/Components/Charts/OccupancyChart';
import RevenueChart from '@/Components/Charts/RevenueChart';
import PieChart from '@/Components/Charts/PieChart';
import BookingTrendsChart from '@/Components/Charts/BookingTrendsChart';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Occupancy', value: '78%', subtitle: 'Today', icon: 'occupancy', trend: 78, trendValue: 5, color: 'amber' },
    { title: 'Revenue Today', value: formatCurrency(85000), subtitle: 'Collection', icon: 'revenue', trend: 70, trendValue: 12, color: 'emerald' },
    { title: 'Check-ins Today', value: '12', subtitle: 'Expected: 18', icon: 'checkins', trend: 40, trendValue: -8, color: 'blue' },
    { title: 'Available Rooms', value: '24', subtitle: 'Out of 120', icon: 'guests', trend: 20, trendValue: 3, color: 'purple' },
];

const monthlyData = [
    { label: 'Jan', value: 72 }, { label: 'Feb', value: 78 }, { label: 'Mar', value: 85 },
    { label: 'Apr', value: 90 }, { label: 'May', value: 88 }, { label: 'Jun', value: 82 },
    { label: 'Jul', value: 75 }, { label: 'Aug', value: 70 }, { label: 'Sep', value: 80 },
    { label: 'Oct', value: 87 }, { label: 'Nov', value: 92 }, { label: 'Dec', value: 95 },
];

const roomStatus = [
    { label: 'Occupied', value: 78, color: '#d4a853' },
    { label: 'Available', value: 24, color: '#22c55e' },
    { label: 'Dirty', value: 8, color: '#f97316' },
    { label: 'Maintenance', value: 6, color: '#ef4444' },
    { label: 'Reserved', value: 4, color: '#3b82f6' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="PMS Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass>
                        <CardHeader><CardTitle>Occupancy Rate</CardTitle></CardHeader>
                        <CardContent><OccupancyChart data={monthlyData} height={250} /></CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader><CardTitle>Room Status Distribution</CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={roomStatus} size={200} /></CardContent>
                    </Card>
                </div>
                <Card glass>
                    <CardHeader><CardTitle>Booking Trends</CardTitle></CardHeader>
                    <CardContent>
                        <BookingTrendsChart data={[
                            { label: 'Jan', bookings: 45, revenue: 85000 }, { label: 'Feb', bookings: 52, revenue: 92000 },
                            { label: 'Mar', bookings: 68, revenue: 110000 }, { label: 'Apr', bookings: 75, revenue: 125000 },
                            { label: 'May', bookings: 70, revenue: 118000 }, { label: 'Jun', bookings: 60, revenue: 105000 },
                        ]} height={250} />
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
