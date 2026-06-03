import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import OccupancyChart from '@/Components/Charts/OccupancyChart';
import BarChart from '@/Components/Charts/BarChart';

export default function Occupancy({ data = {} }) {
    return (
        <AuthenticatedLayout header="Occupancy Report">
            <PageHeader title="Occupancy Report" description="Detailed occupancy analysis" />
            <div className="space-y-6">
                <Card glass>
                    <CardHeader><CardTitle>Occupancy Rate by Month</CardTitle></CardHeader>
                    <CardContent><OccupancyChart data={[
                        { label: 'Jan', value: 72 }, { label: 'Feb', value: 78 }, { label: 'Mar', value: 85 },
                        { label: 'Apr', value: 90 }, { label: 'May', value: 88 }, { label: 'Jun', value: 82 },
                        { label: 'Jul', value: 75 }, { label: 'Aug', value: 70 }, { label: 'Sep', value: 80 },
                        { label: 'Oct', value: 87 }, { label: 'Nov', value: 92 }, { label: 'Dec', value: 95 },
                    ]} height={300} /></CardContent>
                </Card>
                <Card glass>
                    <CardHeader><CardTitle>Occupancy by Room Type</CardTitle></CardHeader>
                    <CardContent><BarChart data={[
                        { label: 'Standard', value: 85, color: '#d4a853' },
                        { label: 'Deluxe', value: 78, color: '#22c55e' },
                        { label: 'Suite', value: 92, color: '#3b82f6' },
                        { label: 'Penthouse', value: 65, color: '#8b5cf6' },
                        { label: 'Villa', value: 70, color: '#f97316' },
                    ]} height={250} showValues /></CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
