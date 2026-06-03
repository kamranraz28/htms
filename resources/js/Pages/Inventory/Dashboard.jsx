import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import PieChart from '@/Components/Charts/PieChart';

const metrics = [
    { title: 'Total Items', value: '156', subtitle: 'Unique products', icon: 'bookings', trend: 75, trendValue: 8, color: 'amber' },
    { title: 'Low Stock Items', value: '12', subtitle: 'Need reorder', icon: 'occupancy', trend: 12, trendValue: -3, color: 'red' },
    { title: 'Pending POs', value: '5', subtitle: 'Orders to receive', icon: 'checkins', trend: 20, trendValue: 2, color: 'blue' },
    { title: 'Stock Value', value: '₹8.5L', subtitle: 'Total inventory', icon: 'revenue', trend: 70, trendValue: 12, color: 'emerald' },
];

const stockStatus = [
    { label: 'In Stock', value: 120, color: '#22c55e' },
    { label: 'Low Stock', value: 12, color: '#f97316' },
    { label: 'Out of Stock', value: 8, color: '#ef4444' },
    { label: 'Overstock', value: 16, color: '#3b82f6' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="Inventory Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Stock Status</CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={stockStatus} size={200} /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Category Distribution</CardTitle></CardHeader>
                        <CardContent><BarChart data={[
                            { label: 'F&B', value: 65, color: '#d4a853' }, { label: 'Cleaning', value: 30, color: '#3b82f6' },
                            { label: 'Stationery', value: 25, color: '#22c55e' }, { label: 'Linen', value: 18, color: '#8b5cf6' },
                            { label: 'Maintenance', value: 12, color: '#f97316' }, { label: 'Other', value: 6, color: '#ef4444' },
                        ]} height={250} showValues /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
