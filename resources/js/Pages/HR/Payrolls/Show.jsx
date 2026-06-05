import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Badge } from '@/Components/ui/Badge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Show({ payroll }) {
    return (
        <AuthenticatedLayout header={`Payroll - ${payroll?.employee?.name || ''}`}>
            <PageHeader title={`Payroll - ${payroll?.employee?.name || ''}`} breadcrumbs={[{ label: 'Payroll', href: '/hr/payrolls' }, { label: payroll?.month + '/' + payroll?.year }]} actions={
                <div className="flex gap-2">
                    <Link href={`/hr/payrolls/${payroll?.id}/payslip`}><Button variant="outline">View Payslip</Button></Link>
                </div>
            } />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass><CardHeader><CardTitle>Employee</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        <p><span className="text-gray-500">Name:</span> <span className="font-medium">{payroll?.employee?.name || '-'}</span></p>
                        <p><span className="text-gray-500">Department:</span> {payroll?.employee?.department?.name || '-'}</p>
                        <p><span className="text-gray-500">Period:</span> {payroll?.month}/{payroll?.year}</p>
                        <p><span className="text-gray-500">Status:</span> <Badge>{payroll?.status || '-'}</Badge></p>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Earnings</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        {[
                            ['Basic Salary', payroll?.basic_salary], ['House Rent', payroll?.house_rent],
                            ['Medical Allowance', payroll?.medical_allowance], ['Conveyance Allowance', payroll?.conveyance_allowance],
                            ['Special Allowance', payroll?.special_allowance], ['Other Allowance', payroll?.other_allowance],
                            ['Overtime', payroll?.overtime_amount],
                        ].map(([label, value]) => (
                            <div key={label} className="flex justify-between border-b pb-1 dark:border-gray-800">
                                <span className="text-gray-500">{label}</span><span className="font-medium">{formatCurrency(value || 0)}</span>
                            </div>
                        ))}
                        <div className="flex justify-between pt-2 font-semibold"><span>Gross Salary</span><span>{formatCurrency(payroll?.gross_salary || 0)}</span></div>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Summary</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        <div className="flex justify-between border-b pb-2 dark:border-gray-800"><span className="text-gray-500">Gross Salary</span><span>{formatCurrency(payroll?.gross_salary || 0)}</span></div>
                        <div className="flex justify-between border-b pb-2 dark:border-gray-800"><span className="text-gray-500">Deductions</span><span className="text-red-500">-{formatCurrency(payroll?.deductions || 0)}</span></div>
                        <div className="flex justify-between border-b pb-2 dark:border-gray-800"><span className="text-gray-500">Loan Deductions</span><span className="text-red-500">-{formatCurrency(payroll?.loans || 0)}</span></div>
                        <div className="flex justify-between pt-2 text-lg font-bold"><span>Net Salary</span><span>{formatCurrency(payroll?.net_salary || 0)}</span></div>
                        {payroll?.payment_date && <p className="text-gray-500 text-xs mt-2">Paid on: {formatDate(payroll.payment_date)}</p>}
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
