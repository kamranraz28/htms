import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import KpiCards from '@/Components/Charts/KpiCards';
import BarChart from '@/Components/Charts/BarChart';
import PieChart from '@/Components/Charts/PieChart';

const COLORS = ['#d4a853', '#22c55e', '#3b82f6', '#f97316', '#8b5cf6', '#ef4444', '#06b6d4', '#ec4899'];

export default function Dashboard({ metrics = [], departments = [], genderRatio = [] }) {
    const deptData = departments.map((d, i) => ({ ...d, color: COLORS[i % COLORS.length] }));
    const genderData = genderRatio.map((g, i) => ({ ...g, color: COLORS[i % COLORS.length] }));

    return (
        <AuthenticatedLayout header="HR Dashboard">
            <div className="space-y-6">
                <KpiCards metrics={metrics} />
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card glass>
                        <CardHeader><CardTitle>Department Distribution</CardTitle></CardHeader>
                        <CardContent><BarChart data={deptData} height={250} showValues /></CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader><CardTitle>Gender Ratio</CardTitle></CardHeader>
                        <CardContent className="flex justify-center"><PieChart data={genderData} size={200} /></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
