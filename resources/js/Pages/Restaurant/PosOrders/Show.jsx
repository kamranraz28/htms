import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDateTime, formatCurrency } from '@/Lib/utils';

export default function Show({ order = {} }) {
    const items = order.pos_order_items || order.posOrderItems || [];
    const total = order.grand_total || order.total_amount || 0;

    return (
        <AuthenticatedLayout header={`Order #${order.order_number || order.id}`}>
            <PageHeader
                title={`Order ${order.order_number || `#${order.id}`}`}
                breadcrumbs={[{ label: 'POS Orders', href: '/restaurant/pos-orders' }, { label: order.order_number || `#${order.id}` }]}
                actions={
                    <Link href={`/restaurant/pos-orders/${order.id}/edit`}><Button variant="outline">Edit</Button></Link>
                }
            />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass><CardHeader><CardTitle>Order Info</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        <div className="flex justify-between"><span className="text-gray-500">Outlet:</span><span>{order.outlet?.name || '-'}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Table:</span><span>{order.table?.table_number || 'Takeaway'}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Customer:</span><span>{order.customer_name || '-'}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Time:</span><span>{formatDateTime(order.created_at)}</span></div>
                        <div><StatusBadge status={order.status || 'pending'} /></div>
                    </CardContent>
                </Card>
                <Card glass className="lg:col-span-2">
                    <CardHeader><CardTitle>Items</CardTitle></CardHeader>
                    <CardContent>
                        <div className="divide-y divide-gray-200 dark:divide-gray-800">
                            {items.map((item, i) => (
                                <div key={i} className="flex justify-between py-2">
                                    <span className="text-sm text-gray-900 dark:text-white">x{item.quantity} {item.menu_item?.name || item.name}</span>
                                    <span className="font-medium">{formatCurrency(item.total_price || item.price * item.quantity)}</span>
                                </div>
                            ))}
                        </div>
                        <div className="flex justify-between border-t pt-3 mt-3 dark:border-gray-800">
                            <span className="text-lg font-bold text-gray-900 dark:text-white">Total</span>
                            <span className="text-lg font-bold text-amber-600">{formatCurrency(total)}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
