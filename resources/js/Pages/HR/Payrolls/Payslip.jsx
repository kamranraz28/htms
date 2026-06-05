import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { Card, CardContent } from '@/Components/ui/Card';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Payslip({ payroll }) {
    return (
        <AuthenticatedLayout header="Payslip">
            <PageHeader title="Payslip" breadcrumbs={[{ label: 'Payroll', href: '/hr/payrolls' }, { label: 'Payslip' }]} actions={
                <Button variant="outline" onClick={() => window.print()}>Print</Button>
            } />
            <Card glass className="max-w-2xl mx-auto print:shadow-none" id="payslip">
                <CardContent className="p-8 space-y-6">
                    <div className="text-center border-b pb-4">
                        <h2 className="text-xl font-bold">Payslip</h2>
                        <p className="text-sm text-gray-500">{payroll?.employee?.name} - {payroll?.month}/{payroll?.year}</p>
                    </div>
                    <div className="grid grid-cols-2 gap-4 text-sm">
                        {[
                            ['Employee', payroll?.employee?.name || '-'], ['Department', payroll?.employee?.department?.name || '-'],
                            ['Pay Period', `${payroll?.month}/${payroll?.year}`], ['Status', payroll?.status],
                        ].map(([l, v]) => (
                            <div key={l} className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">{l}</span><span className="font-medium">{v}</span></div>
                        ))}
                    </div>
                    <div className="border-t pt-4">
                        <h3 className="font-semibold mb-2">Earnings</h3>
                        {[
                            ['Basic Salary', payroll?.basic_salary], ['House Rent', payroll?.house_rent],
                            ['Medical', payroll?.medical_allowance], ['Conveyance', payroll?.conveyance_allowance],
                            ['Special Allowance', payroll?.special_allowance], ['Overtime', payroll?.overtime_amount],
                        ].map(([l, v]) => (
                            <div key={l} className="flex justify-between text-sm py-1"><span>{l}</span><span>{formatCurrency(v || 0)}</span></div>
                        ))}
                        <div className="flex justify-between font-bold border-t pt-2 mt-2"><span>Gross Salary</span><span>{formatCurrency(payroll?.gross_salary || 0)}</span></div>
                    </div>
                    <div className="border-t pt-4">
                        <div className="flex justify-between text-sm"><span className="text-gray-500">Deductions</span><span className="text-red-500">-{formatCurrency((payroll?.deductions || 0) + (payroll?.loans || 0))}</span></div>
                        <div className="flex justify-between text-lg font-bold mt-2"><span>Net Salary</span><span>{formatCurrency(payroll?.net_salary || 0)}</span></div>
                    </div>
                    {payroll?.payment_date && <p className="text-xs text-gray-500 text-center">Paid on {formatDate(payroll.payment_date)}</p>}
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
