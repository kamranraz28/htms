import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/Table';
import { formatCurrency } from '@/Lib/utils';

export default function TrialBalance({ data = {} }) {
    const accounts = Array.isArray(data.accounts) ? data.accounts : [];
    const totalDebit = accounts.reduce((s, r) => s + Number(r.debit || 0), 0);
    const totalCredit = accounts.reduce((s, r) => s + Number(r.credit || 0), 0);

    return (
        <AuthenticatedLayout header="Trial Balance">
            <PageHeader title="Trial Balance" />
            <Card glass>
                <CardHeader><CardTitle>Trial Balance</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader><TableRow><TableHead>Account</TableHead><TableHead className="text-right">Debit</TableHead><TableHead className="text-right">Credit</TableHead></TableRow></TableHeader>
                        <TableBody>
                            {accounts.map((row, i) => (
                                <TableRow key={i}><TableCell>{row.account_name || row.account_code}</TableCell><TableCell className="text-right">{row.debit ? formatCurrency(row.debit) : '-'}</TableCell><TableCell className="text-right">{row.credit ? formatCurrency(row.credit) : '-'}</TableCell></TableRow>
                            ))}
                        </TableBody>
                    </Table>
                    <div className="flex justify-end mt-4 gap-8 text-sm font-bold">
                        <span>Total Debit: {formatCurrency(totalDebit)}</span>
                        <span>Total Credit: {formatCurrency(totalCredit)}</span>
                    </div>
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
