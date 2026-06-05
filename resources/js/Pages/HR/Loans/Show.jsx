import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Show({ loan }) {
    return (
        <AuthenticatedLayout header={`Loan - ${loan?.employee?.name || ''}`}>
            <PageHeader title={`Loan - ${loan?.employee?.name || ''}`} breadcrumbs={[{ label: 'Loans', href: '/hr/loans' }, { label: 'Detail' }]} actions={
                <div className="flex gap-2">
                    {loan?.status === 'pending' && (
                        <><form method="POST" action={route('hr.loans.approve', loan.id)} className="inline"><Button type="submit">Approve</Button></form>
                        <form method="POST" action={route('hr.loans.reject', loan.id)} className="inline"><Button variant="destructive" type="submit">Reject</Button></form></>
                    )}
                    {loan?.status === 'approved' && (
                        <form method="POST" action={route('hr.loans.disburse', loan.id)} className="inline"><Button type="submit">Disburse</Button></form>
                    )}
                </div>
            } />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass><CardHeader><CardTitle>Loan Details</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        {[
                            ['Employee', loan?.employee?.name || '-'],
                            ['Loan Type', loan?.loan_type || '-'],
                            ['Amount', formatCurrency(loan?.amount || 0)],
                            ['Interest Rate', loan?.interest_rate ? `${loan.interest_rate}%` : '-'],
                            ['Installments', loan?.total_installments || '-'],
                            ['Monthly', formatCurrency(loan?.installment_amount || 0)],
                            ['Status', loan?.status ? <StatusBadge status={loan.status} /> : '-'],
                        ].map(([l, v]) => (
                            <div key={l} className="flex justify-between border-b pb-1 dark:border-gray-800">
                                <span className="text-gray-500">{l}</span><span className="font-medium">{v}</span>
                            </div>
                        ))}
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Payment Schedule</CardTitle></CardHeader>
                    <CardContent className="text-sm space-y-2">
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Total Amount</span><span className="font-medium">{formatCurrency(loan?.amount || 0)}</span></div>
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Paid</span><span className="font-medium text-green-600">{formatCurrency(loan?.paid_amount || 0)}</span></div>
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Balance</span><span className="font-medium">{(loan?.amount || 0) - (loan?.paid_amount || 0) > 0 ? formatCurrency((loan?.amount || 0) - (loan?.paid_amount || 0)) : '-'}</span></div>
                        <div className="flex justify-between pt-2"><span className="text-gray-500">Paid Installments</span><span>{loan?.paid_installments || 0} / {loan?.total_installments || '-'}</span></div>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Dates</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Applied</span><span>{loan?.created_at ? formatDate(loan.created_at) : '-'}</span></div>
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Approved</span><span>{loan?.approval_date ? formatDate(loan.approval_date) : '-'}</span></div>
                        <div className="flex justify-between border-b pb-1 dark:border-gray-800"><span className="text-gray-500">Disbursed</span><span>{loan?.disbursement_date ? formatDate(loan.disbursement_date) : '-'}</span></div>
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
