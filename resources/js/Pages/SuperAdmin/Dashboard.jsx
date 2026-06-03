import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { KPI_Card } from '@/Components/ui/KPI_Card';
import KpiCards from '@/Components/Charts/KpiCards';
import OccupancyChart from '@/Components/Charts/OccupancyChart';
import RevenueChart from '@/Components/Charts/RevenueChart';
import PieChart from '@/Components/Charts/PieChart';
import { formatCurrency } from '@/Lib/utils';

const metrics = [
    { title: 'Total Properties', value: '3', subtitle: 'Across all branches', icon: 'occupancy', trend: 75, trendValue: 100, color: 'amber' },
    { title: 'Total Users', value: '24', subtitle: 'Active staff members', icon: 'guests', trend: 60, trendValue: 12, color: 'blue' },
    { title: 'Total Revenue', value: formatCurrency(1250000), subtitle: 'This month', icon: 'revenue', trend: 85, trendValue: 23, color: 'emerald' },
    { title: 'System Health', value: '98.5%', subtitle: 'All systems operational', icon: 'checkins', trend: 100, trendValue: 0, color: 'purple' },
];

const occupancyData = [
    { label: 'Jan', value: 72 }, { label: 'Feb', value: 78 }, { label: 'Mar', value: 85 },
    { label: 'Apr', value: 90 }, { label: 'May', value: 88 }, { label: 'Jun', value: 82 },
    { label: 'Jul', value: 75 }, { label: 'Aug', value: 70 }, { label: 'Sep', value: 80 },
    { label: 'Oct', value: 87 }, { label: 'Nov', value: 92 }, { label: 'Dec', value: 95 },
];

const roomStatus = [
    { label: 'Occupied', value: 45, color: '#d4a853' },
    { label: 'Available', value: 30, color: '#22c55e' },
    { label: 'Maintenance', value: 10, color: '#ef4444' },
    { label: 'Dirty', value: 8, color: '#f97316' },
    { label: 'Reserved', value: 7, color: '#3b82f6' },
];

const recentActivity = [
    { action: 'New user registered', user: 'Admin', time: '2 min ago', type: 'user' },
    { action: 'Reservation #1024 confirmed', user: 'Front Desk', time: '15 min ago', type: 'booking' },
    { action: 'Payment of ₹25,000 received', user: 'Accounting', time: '1 hour ago', type: 'payment' },
    { action: 'New property added: Grand Suites', user: 'Admin', time: '3 hours ago', type: 'property' },
    { action: 'Backup completed successfully', user: 'System', time: '5 hours ago', type: 'system' },
    { action: 'Rate plan updated: Peak Season', user: 'Manager', time: '1 day ago', type: 'rate' },
];

export default function Dashboard() {
    return (
        <AuthenticatedLayout header="Super Admin Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />

                <div className="grid gap-6 lg:grid-cols-3">
                    <Card glass className="lg:col-span-2">
                        <CardHeader>
                            <CardTitle>Occupancy Trends</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <OccupancyChart data={occupancyData} height={250} />
                        </CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader>
                            <CardTitle>Room Status</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <PieChart data={roomStatus} size={200} />
                        </CardContent>
                    </Card>
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass>
                        <CardHeader>
                            <CardTitle>Revenue Overview</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <RevenueChart
                                data={[
                                    { label: 'Jan', revenue: 85000 }, { label: 'Feb', revenue: 92000 },
                                    { label: 'Mar', revenue: 110000 }, { label: 'Apr', revenue: 125000 },
                                    { label: 'May', revenue: 118000 }, { label: 'Jun', revenue: 105000 },
                                    { label: 'Jul', revenue: 98000 }, { label: 'Aug', revenue: 90000 },
                                    { label: 'Sep', revenue: 108000 }, { label: 'Oct', revenue: 120000 },
                                    { label: 'Nov', revenue: 135000 }, { label: 'Dec', revenue: 150000 },
                                ]}
                                height={250}
                            />
                        </CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader>
                            <CardTitle>Recent Activity</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-3">
                                {recentActivity.map((a, i) => (
                                    <div key={i} className="flex items-center gap-3 rounded-lg bg-gray-50 p-3 dark:bg-gray-900">
                                        <div className="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 dark:bg-amber-900/30">
                                            <svg className="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                        <div className="flex-1 min-w-0">
                                            <p className="text-sm font-medium text-gray-900 dark:text-white truncate">{a.action}</p>
                                            <p className="text-xs text-gray-500 dark:text-gray-400">{a.user} - {a.time}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
