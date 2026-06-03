import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import PieChart from '@/Components/Charts/PieChart';

const metrics = [
    { title: 'Total Employees', value: '85', subtitle: 'Active staff', icon: 'guests', trend: 85, trendValue: 5, color: 'amber' },
    { title: 'Present Today', value: '72', subtitle: '85% attendance', icon: 'checkins', trend: 85, trendValue: 3, color: 'emerald' },
    { title: 'On Leave', value: '8', subtitle: 'Today', icon: 'bookings', trend: 10, trendValue: -2, color: 'blue' },
    { title: 'Open Positions', value: '5', subtitle: 'To be filled', icon: 'occupancy', trend: 15, trendValue: -10, color: 'purple' },
];

const deptData = [
    { label: 'Front Desk', value: 12, color: '#d4a853' }, { label: 'Housekeeping', value: 25, color: '#22c55e' },
    { label: 'Kitchen', value: 18, color: '#3b82f6' }, { label: 'Restaurant', value: 15, color: '#f97316' },
    { label: 'Management', value: 8, color: '#8b5cf6' }, { label: 'Maintenance', value: 7, color: '#ef4444' },
];

const genderData = [
    { label: 'Male', value: 55, color: '#3b82f6' }, { label: 'Female', value: 28, color: '#d4a853' }, { label: 'Other', value: 2, color: '#8b5cf6' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="HR Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Department Distribution</CardTitle></CardHeader>
                        <CardContent><BarChart data={deptData} height={250} showValues /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Gender Ratio</CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={genderData} size={200} /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
