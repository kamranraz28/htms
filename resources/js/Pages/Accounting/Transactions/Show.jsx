import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Badge } from '@/Components/ui/Badge';
import { Link } from '@inertiajs/react';
import { Button } from '@/Components/ui/Button';
import { formatCurrency, formatDate } from '@/Lib/utils';

export default function Show({ transaction }) {
    return (
        <AuthenticatedLayout header="Transaction Details">
            <div className="max-w-2xl mx-auto space-y-6">
                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <CardTitle>Transaction #{transaction.id}</CardTitle>
                            <Badge variant={transaction.type === 'debit' ? 'destructive' : 'success'}>{transaction.type}</Badge>
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid grid-cols-2 gap-4">
                            <div><p className="text-sm text-gray-500">Date</p><p className="font-medium">{formatDate(transaction.transaction_date)}</p></div>
                            <div><p className="text-sm text-gray-500">Amount</p><p className="font-medium">{formatCurrency(transaction.amount)}</p></div>
                            <div><p className="text-sm text-gray-500">Account</p><p className="font-medium">{transaction.account?.name || '-'}</p></div>
                            <div><p className="text-sm text-gray-500">Property</p><p className="font-medium">{transaction.property?.name || '-'}</p></div>
                            <div className="col-span-2"><p className="text-sm text-gray-500">Description</p><p className="font-medium">{transaction.description || '-'}</p></div>
                            <div className="col-span-2"><p className="text-sm text-gray-500">Notes</p><p className="font-medium">{transaction.notes || '-'}</p></div>
                        </div>
                    </CardContent>
                    <div className="flex items-center justify-end gap-3 border-t p-6">
                        <Link href={route('accounting.transactions.index')}><Button variant="outline">Back</Button></Link>
                    </div>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
