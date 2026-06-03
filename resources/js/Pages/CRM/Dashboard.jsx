import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import PieChart from '@/Components/Charts/PieChart';

const metrics = [
    { title: 'Total Guests', value: '1,250', subtitle: 'Registered', icon: 'guests', trend: 75, trendValue: 18, color: 'amber' },
    { title: 'Loyalty Members', value: '380', subtitle: '30% conversion', icon: 'checkins', trend: 30, trendValue: 12, color: 'emerald' },
    { title: 'Active Campaigns', value: '3', subtitle: 'Running', icon: 'bookings', trend: 20, trendValue: 1, color: 'blue' },
    { title: 'Avg Rating', value: '4.5 ★', subtitle: 'From 200 reviews', icon: 'revenue', trend: 90, trendValue: 5, color: 'purple' },
];

const tierData = [
    { label: 'Gold', value: 120, color: '#d4a853' }, { label: 'Silver', value: 180, color: '#94a3b8' },
    { label: 'Platinum', value: 50, color: '#8b5cf6' }, { label: 'Bronze', value: 30, color: '#f97316' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="CRM Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Loyalty Tier Distribution</ CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={tierData} size={200} /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Monthly Feedback Score</CardTitle></CardHeader>
                        <CardContent><BarChart data={[
                            { label: 'Jan', value: 4.2, color: '#d4a853' }, { label: 'Feb', value: 4.3, color: '#d4a853' },
                            { label: 'Mar', value: 4.5, color: '#d4a853' }, { label: 'Apr', value: 4.4, color: '#d4a853' },
                            { label: 'May', value: 4.6, color: '#d4a853' }, { label: 'Jun', value: 4.5, color: '#d4a853' },
                        ]} height={250} showValues /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
