import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/Table';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Show({ order = {} }) {
    return (
        <AuthenticatedLayout header={`PO ${order.po_number || `#${order.id}`}`}>
            <PageHeader title={`Purchase Order ${order.po_number || `#${order.id}`}`} breadcrumbs={[{ label: 'Purchase Orders', href: '/inventory/purchase-orders' }, { label: order.po_number || `#${order.id}` }]} />
            <div className="grid gap-6 lg:grid-cols-3 mb-6">
                <Card glass><CardContent className="p-4">
                    <p className="text-sm text-gray-500">Vendor</p>
                    <p className="font-medium text-gray-900 dark:text-white">{order.vendor?.name}</p>
                </CardContent></Card>
                <Card glass><CardContent className="p-4">
                    <p className="text-sm text-gray-500">Order Date</p>
                    <p className="font-medium">{formatDate(order.date)}</p>
                </CardContent></Card>
                <Card glass><CardContent className="p-4">
                    <p className="text-sm text-gray-500">Status</p>
                    <StatusBadge status={order.status} />
                </CardContent></Card>
            </div>
            <Card glass><CardHeader><CardTitle>Order Items</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader><TableRow><TableHead>Item</TableHead><TableHead className="text-right">Qty</TableHead><TableHead className="text-right">Unit Price</TableHead><TableHead className="text-right">Total</TableHead></TableRow></TableHeader>
                        <TableBody>
                            {order.items?.map((line, i) => (
                                <TableRow key={i}><TableCell>{line.item?.name}</TableCell><TableCell className="text-right">{line.quantity}</TableCell><TableCell className="text-right">{formatCurrency(line.unit_price)}</TableCell><TableCell className="text-right">{formatCurrency(line.quantity * line.unit_price)}</TableCell></TableRow>
                            ))}
                        </TableBody>
                    </Table>
                    <div className="flex justify-end mt-4 text-lg font-bold">Total: {formatCurrency(order.total)}</div>
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
