import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Badge } from '@/Components/ui/Badge';
import { formatDateTime, formatCurrency } from '@/Lib/utils';

export default function Index({ orders = [] }) {
    const pendingOrders = orders.filter((o) => o.status === 'pending' || o.status === 'preparing');
    const completedOrders = orders.filter((o) => o.status === 'completed' || o.status === 'served');

    return (
        <AuthenticatedLayout header="KOT Management">
            <PageHeader title="Kitchen Order Tickets" description="View and manage KOTs" />
            <div className="grid gap-6 lg:grid-cols-2">
                <div>
                    <h3 className="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Pending / Preparing</h3>
                    <div className="space-y-3">
                        {pendingOrders.length === 0 ? (
                            <Card glass><CardContent className="p-6 text-center text-gray-500">No pending orders</CardContent></Card>
                        ) : pendingOrders.map((order) => (
                            <Card key={order.id} glass className="border-l-4 border-l-amber-500">
                                <CardContent className="p-4">
                                    <div className="flex items-start justify-between mb-2">
                                        <div>
                                            <span className="text-lg font-bold text-gray-900 dark:text-white">#{order.order_number}</span>
                                            <span className="ml-2 text-sm text-gray-500">{order.outlet?.name}</span>
                                        </div>
                                        <StatusBadge status={order.status} />
                                    </div>
                                    <div className="space-y-1 mb-2">
                                        {order.items?.map((item, i) => (
                                            <div key={i} className="flex justify-between text-sm">
                                                <span className="text-gray-700 dark:text-gray-300">x{item.quantity} {item.name}</span>
                                                <span className="text-gray-500">{formatCurrency(item.price * item.quantity)}</span>
                                            </div>
                                        ))}
                                    </div>
                                    <div className="flex items-center justify-between text-xs text-gray-500 border-t pt-2 dark:border-gray-800">
                                        <span>Table: {order.table?.number || 'Takeaway'}</span>
                                        <span>{formatDateTime(order.created_at)}</span>
                                    </div>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
                <div>
                    <h3 className="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Completed / Served</h3>
                    <div className="space-y-3">
                        {completedOrders.length === 0 ? (
                            <Card glass><CardContent className="p-6 text-center text-gray-500">No completed orders</CardContent></Card>
                        ) : completedOrders.map((order) => (
                            <Card key={order.id} glass className="border-l-4 border-l-emerald-500 opacity-75">
                                <CardContent className="p-4">
                                    <div className="flex items-start justify-between mb-2">
                                        <div>
                                            <span className="text-lg font-bold text-gray-900 dark:text-white">#{order.order_number}</span>
                                            <span className="ml-2 text-sm text-gray-500">{order.outlet?.name}</span>
                                        </div>
                                        <StatusBadge status={order.status} />
                                    </div>
                                    <div className="text-xs text-gray-500 flex justify-between border-t pt-2 dark:border-gray-800">
                                        <span>Table: {order.table?.number || 'Takeaway'}</span>
                                        <span>{formatDateTime(order.created_at)}</span>
                                    </div>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
