import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Badge } from '@/Components/ui/Badge';
import { Button } from '@/Components/ui/Button';
import { Avatar } from '@/Components/ui/Avatar';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency, getInitials } from '@/Lib/utils';

export default function Show({ guest = {} }) {
    return (
        <AuthenticatedLayout header={`Guest: ${guest.name}`}>
            <PageHeader
                title={guest.name}
                description={`Guest since ${formatDate(guest.created_at)}`}
                breadcrumbs={[{ label: 'Guests', href: '/pms/guests' }, { label: guest.name }]}
                actions={
                    <div className="flex gap-2">
                        <Link href={`/pms/guests/${guest.id}/edit`}><Button variant="outline">Edit</Button></Link>
                        <Link href={`/pms/reservations/create?guest_id=${guest.id}`}><Button>New Reservation</Button></Link>
                    </div>
                }
            />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass>
                    <CardContent className="p-6 text-center">
                        <Avatar name={guest.name} size="xl" className="mx-auto mb-3" />
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white">{guest.name}</h3>
                        <p className="text-sm text-gray-500">{guest.email}</p>
                        <p className="text-sm text-gray-500">{guest.phone}</p>
                        <div className="mt-3"><Badge variant={guest.status === 'active' ? 'success' : 'secondary'}>{guest.status || 'Active'}</Badge></div>
                    </CardContent>
                </Card>
                <div className="lg:col-span-2 space-y-6">
                    <Card glass>
                        <CardHeader><CardTitle>Personal Information</CardTitle></CardHeader>
                        <CardContent>
                            <dl className="grid grid-cols-2 gap-4 text-sm">
                                {[
                                    ['Email', guest.email], ['Phone', guest.phone],
                                    ['Alternate Phone', guest.alternate_phone || '-'],
                                    ['ID Type', guest.id_type || '-'], ['ID Number', guest.id_number || '-'],
                                    ['Nationality', guest.nationality || '-'], ['Company', guest.company || '-'],
                                    ['City', guest.city || '-'], ['State', guest.state || '-'],
                                    ['Country', guest.country || '-'], ['ZIP', guest.zip || '-'],
                                ].map(([label, value]) => (
                                    <div key={label} className="border-b border-gray-100 pb-2 dark:border-gray-800">
                                        <dt className="text-gray-500 dark:text-gray-400">{label}</dt>
                                        <dd className="font-medium text-gray-900 dark:text-white">{value}</dd>
                                    </div>
                                ))}
                            </dl>
                        </CardContent>
                    </Card>
                    <Card glass>
                        <CardHeader><CardTitle>Recent Stays</CardTitle></CardHeader>
                        <CardContent>
                            {guest.reservations?.length > 0 ? (
                                <div className="space-y-2">
                                    {guest.reservations.map((r) => (
                                        <div key={r.id} className="flex items-center justify-between rounded-lg bg-gray-50 p-3 dark:bg-gray-900">
                                            <div><p className="text-sm font-medium text-gray-900 dark:text-white">Room {r.room?.number}</p>
                                            <p className="text-xs text-gray-500">{formatDate(r.check_in)} - {formatDate(r.check_out)}</p></div>
                                            <div className="text-right"><p className="text-sm font-medium">{formatCurrency(r.total)}</p>
                                            <Badge variant={r.status === 'checked_out' ? 'secondary' : r.status === 'checked_in' ? 'success' : 'default'}>{r.status}</Badge></div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-sm text-gray-500">No previous stays</p>
                            )}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
