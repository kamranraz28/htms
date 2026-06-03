import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import PieChart from '@/Components/Charts/PieChart';

const metrics = [
    { title: 'Tasks Today', value: '18', subtitle: '6 pending', icon: 'bookings', trend: 60, trendValue: 0, color: 'amber' },
    { title: 'Completed', value: '12', subtitle: '67% completion', icon: 'checkins', trend: 67, trendValue: 15, color: 'emerald' },
    { title: 'Dirty Rooms', value: '8', subtitle: 'Need cleaning', icon: 'occupancy', trend: 10, trendValue: -5, color: 'red' },
    { title: 'Laundry Items', value: '45', subtitle: 'Today', icon: 'revenue', trend: 45, trendValue: 10, color: 'blue' },
];

const taskStatus = [
    { label: 'Pending', value: 6, color: '#f97316' },
    { label: 'In Progress', value: 8, color: '#3b82f6' },
    { label: 'Completed', value: 12, color: '#22c55e' },
];

const roomStatus = [
    { label: 'Clean', value: 85, color: '#22c55e' },
    { label: 'Dirty', value: 8, color: '#f97316' },
    { label: 'Inspected', value: 7, color: '#3b82f6' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="Housekeeping Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass><CardHeader><CardTitle>Room Status</CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={roomStatus} size={200} /></CardContent>
                    </Card>
                    <Card glass><CardHeader><CardTitle>Task Status</CardTitle></CardHeader>
                        <CardContent><BarChart data={taskStatus} height={200} showValues /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
