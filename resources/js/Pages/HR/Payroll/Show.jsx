import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency } from '@/Lib/utils';

export default function Show({ payroll = {} }) {
    return (
        <AuthenticatedLayout header="Payslip">
            <PageHeader title={`Payslip - ${payroll.month || ''}`} breadcrumbs={[{ label: 'Payroll', href: '/hr/payroll' }, { label: payroll.month }]} />
            <div className="max-w-2xl mx-auto">
                <Card glass>
                    <CardContent className="p-8">
                        <div className="text-center mb-6 border-b pb-4 dark:border-gray-800">
                            <h2 className="text-xl font-bold text-gray-900 dark:text-white">SKS INN Resort</h2>
                            <p className="text-sm text-gray-500">Salary Slip - {payroll.month}</p>
                        </div>
                        <div className="mb-4">
                            <p className="font-medium text-gray-900 dark:text-white">{payroll.employee?.name}</p>
                            <p className="text-sm text-gray-500">{payroll.employee?.employee_code} - {payroll.employee?.department?.name}</p>
                        </div>
                        <div className="space-y-2 border-t pt-4 dark:border-gray-800">
                            <div className="flex justify-between"><span className="text-gray-500">Basic Salary</span><span>{formatCurrency(payroll.basic_salary || 0)}</span></div>
                            <div className="flex justify-between"><span className="text-gray-500">Allowances</span><span>{formatCurrency(payroll.allowances || 0)}</span></div>
                            <div className="flex justify-between"><span className="text-gray-500">Bonus</span><span>{formatCurrency(payroll.bonus || 0)}</span></div>
                            <div className="flex justify-between text-red-600"><span>Deductions</span><span>-{formatCurrency(payroll.deductions || 0)}</span></div>
                            <div className="flex justify-between border-t pt-2 text-lg font-bold dark:border-gray-800"><span>Net Pay</span><span className="text-amber-600">{formatCurrency(payroll.net_pay || 0)}</span></div>
                        </div>
                        <div className="mt-4 flex justify-between items-center">
                            <StatusBadge status={payroll.status || 'pending'} />
                            <button className="text-sm text-amber-600 hover:underline">Download PDF</button>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
