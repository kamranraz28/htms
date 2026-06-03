import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/Table';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Show({ invoice = {} }) {
    return (
        <AuthenticatedLayout header={`Invoice ${invoice.number}`}>
            <PageHeader title={`Invoice ${invoice.number}`} breadcrumbs={[{ label: 'Invoices', href: '/accounting/invoices' }, { label: invoice.number }]} actions={<div className="flex gap-2"><Button variant="outline">Download PDF</Button><Button>Mark as Paid</Button></div>} />
            <div className="max-w-4xl mx-auto">
                <Card glass>
                    <CardContent className="p-8">
                        <div className="flex justify-between items-start mb-6">
                            <div><h2 className="text-xl font-bold text-gray-900 dark:text-white">SKS INN Resort</h2><p className="text-sm text-gray-500">Invoice #{invoice.number}</p></div>
                            <StatusBadge status={invoice.status || 'pending'} />
                        </div>
                        <div className="grid grid-cols-2 gap-4 mb-6 text-sm">
                            <div><p className="text-gray-500">Bill To:</p><p className="font-medium">{invoice.customer?.name || invoice.customer_name}</p><p className="text-gray-500">{invoice.customer?.email}</p></div>
                            <div className="text-right"><p className="text-gray-500">Date: {formatDate(invoice.date)}</p><p className="text-gray-500">Due: {formatDate(invoice.due_date)}</p></div>
                        </div>
                        <Table>
                            <TableHeader><TableRow><TableHead>Description</TableHead><TableHead className="text-right">Qty</TableHead><TableHead className="text-right">Rate</TableHead><TableHead className="text-right">Amount</TableHead></TableRow></TableHeader>
                            <TableBody>
                                {invoice.items?.map((item, i) => (
                                    <TableRow key={i}><TableCell>{item.description}</TableCell><TableCell className="text-right">{item.quantity}</TableCell><TableCell className="text-right">{formatCurrency(item.rate)}</TableCell><TableCell className="text-right">{formatCurrency(item.amount)}</TableCell></TableRow>
                                ))}
                            </TableBody>
                        </Table>
                        <div className="flex justify-end mt-4">
                            <div className="w-64 space-y-1 text-sm">
                                <div className="flex justify-between"><span>Subtotal:</span><span>{formatCurrency(invoice.subtotal)}</span></div>
                                <div className="flex justify-between"><span>Tax:</span><span>{formatCurrency(invoice.tax)}</span></div>
                                {invoice.discount > 0 && <div className="flex justify-between text-red-600"><span>Discount:</span><span>-{formatCurrency(invoice.discount)}</span></div>}
                                <div className="flex justify-between text-lg font-bold border-t pt-1"><span>Total:</span><span className="text-amber-600">{formatCurrency(invoice.total)}</span></div>
                            </div>
                        </div>
                        {invoice.notes && <div className="mt-6 text-sm text-gray-500 border-t pt-4"><p className="font-medium text-gray-700 dark:text-gray-300">Notes:</p><p>{invoice.notes}</p></div>}
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
