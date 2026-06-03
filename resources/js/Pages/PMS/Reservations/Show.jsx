import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { StatusBadge } from '@/Components/ui/StatusBadge';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Show({ reservation = {} }) {
    return (
        <AuthenticatedLayout header={`Reservation #${reservation.reference || reservation.id}`}>
            <PageHeader
                title={`Reservation ${reservation.reference || `#${reservation.id}`}`}
                breadcrumbs={[{ label: 'Reservations', href: '/pms/reservations' }, { label: reservation.reference || `#${reservation.id}` }]}
                actions={<div className="flex gap-2"><Link href={`/pms/reservations/${reservation.id}/edit`}><Button variant="outline">Edit</Button></Link></div>}
            />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass><CardHeader><CardTitle>Guest Info</CardTitle></CardHeader>
                    <CardContent>
                        <p className="text-lg font-semibold text-gray-900 dark:text-white">{reservation.guest?.name}</p>
                        <p className="text-sm text-gray-500">{reservation.guest?.email}</p>
                        <p className="text-sm text-gray-500">{reservation.guest?.phone}</p>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Stay Details</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        <div className="flex justify-between"><span className="text-gray-500">Room:</span><span className="font-medium">{reservation.room?.number}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Check-in:</span><span>{formatDate(reservation.check_in)}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Check-out:</span><span>{formatDate(reservation.check_out)}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Guests:</span><span>{reservation.adults} Adults, {reservation.children} Children</span></div>
                    </CardContent>
                </Card>
                <Card glass><CardHeader><CardTitle>Payment</CardTitle></CardHeader>
                    <CardContent className="space-y-2">
                        <div className="flex justify-between"><span className="text-gray-500">Total:</span><span className="font-bold">{formatCurrency(reservation.total)}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Paid:</span><span className="text-emerald-600">{formatCurrency(reservation.paid || 0)}</span></div>
                        <div className="flex justify-between"><span className="text-gray-500">Balance:</span><span className="text-red-600">{formatCurrency((reservation.total || 0) - (reservation.paid || 0))}</span></div>
                        <div className="mt-2"><StatusBadge status={reservation.status} /></div>
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
