import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Input } from '@/Components/ui/Input';
import { Button } from '@/Components/ui/Button';

export default function Create() {
    const { data, setData, errors, processing, post } = useForm({
        month: new Date().getMonth() + 1,
        year: new Date().getFullYear(),
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('hr.payrolls.generate'));
    };

    const months = [
        { value: 1, label: 'January' }, { value: 2, label: 'February' }, { value: 3, label: 'March' },
        { value: 4, label: 'April' }, { value: 5, label: 'May' }, { value: 6, label: 'June' },
        { value: 7, label: 'July' }, { value: 8, label: 'August' }, { value: 9, label: 'September' },
        { value: 10, label: 'October' }, { value: 11, label: 'November' }, { value: 12, label: 'December' },
    ];

    return (
        <AuthenticatedLayout header="Generate Payroll">
            <form onSubmit={handleSubmit} className="max-w-md mx-auto">
                <Card glass>
                    <CardHeader><CardTitle>Generate Payroll</CardTitle></CardHeader>
                    <CardContent className="space-y-4">
                        <div>
                            <label className="block text-sm font-medium mb-1">Month</label>
                            <select value={data.month} onChange={(e) => setData('month', parseInt(e.target.value))} className="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                                {months.map((m) => <option key={m.value} value={m.value}>{m.label}</option>)}
                            </select>
                        </div>
                        <Input label="Year" type="number" required value={data.year} onChange={(e) => setData('year', parseInt(e.target.value))} error={errors.year} />
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Button type="button" variant="outline" onClick={() => window.history.back()}>Cancel</Button>
                        <Button type="submit" disabled={processing}>Generate</Button>
                    </div>
                </Card>
            </form>
        </AuthenticatedLayout>
    );
}
