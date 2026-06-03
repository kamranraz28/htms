import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/Table';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Show({ entry = {} }) {
    return (
        <AuthenticatedLayout header={`Journal Entry ${entry.reference || `#${entry.id}`}`}>
            <PageHeader title={`Journal Entry ${entry.reference || `#${entry.id}`}`} breadcrumbs={[{ label: 'Journal Entries', href: '/accounting/journal-entries' }, { label: entry.reference || `#${entry.id}` }]} />
            <div className="grid gap-6 lg:grid-cols-3 mb-6">
                <Card glass><CardHeader><CardTitle>Details</CardTitle></CardHeader>
                    <CardContent className="space-y-2 text-sm">
                        <div className="flex justify-between"><span className="text-gray-500">Date:</span><span>{formatDate(entry.date)}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Reference:</span><span>{entry.reference || '-'}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Description:</span><span>{entry.description}</span></div>
                    </CardContent>
                </Card>
            </div>
            <Card glass><CardHeader><CardTitle>Entry Lines</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader><TableRow><TableHead>Account</TableHead><TableHead>Description</TableHead><TableHead className="text-right">Debit</TableHead><TableHead className="text-right">Credit</TableHead></TableRow></TableHeader>
                        <TableBody>
                            {entry.lines?.map((line, i) => (
                                <TableRow key={i}><TableCell>{line.account?.code} - {line.account?.name}</TableCell><TableCell>{line.description}</TableCell><TableCell className="text-right">{line.debit ? formatCurrency(line.debit) : '-'}</TableCell><TableCell className="text-right">{line.credit ? formatCurrency(line.credit) : '-'}</TableCell></TableRow>
                            ))}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
