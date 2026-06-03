import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/Card';
import { Badge } from '@/Components/ui/Badge';
import { Avatar } from '@/Components/ui/Avatar';
import { Button } from '@/Components/ui/Button';
import { Link } from '@inertiajs/react';
import { formatDate, formatCurrency } from '@/Lib/utils';

export default function Show({ employee = {} }) {
    return (
        <AuthenticatedLayout header={`Employee: ${employee.name}`}>
            <PageHeader title={employee.name} breadcrumbs={[{ label: 'Employees', href: '/hr/employees' }, { label: employee.name }]} actions={<Link href={`/hr/employees/${employee.id}/edit`}><Button variant="outline">Edit</Button></Link>} />
            <div className="grid gap-6 lg:grid-cols-3">
                <Card glass><CardContent className="p-6 text-center">
                    <Avatar name={employee.name} size="xl" className="mx-auto mb-3" />
                    <h3 className="text-lg font-semibold text-gray-900 dark:text-white">{employee.name}</h3>
                    <p className="text-sm text-gray-500">{employee.designation?.name || employee.position}</p>
                    <p className="text-xs text-gray-400">{employee.email}</p>
                    <div className="mt-3"><Badge>{employee.status}</Badge></div>
                </CardContent></Card>
                <div className="lg:col-span-2 space-y-6">
                    <Card glass><CardHeader><CardTitle>Employee Details</CardTitle></CardHeader>
                        <CardContent><dl className="grid grid-cols-2 gap-4 text-sm">
                            {[['Employee Code', employee.employee_code], ['Department', employee.department?.name], ['Position', employee.designation?.name || employee.position], ['Phone', employee.phone], ['Joining Date', formatDate(employee.joining_date)], ['Salary', formatCurrency(employee.salary)], ['Employment Type', employee.employment_type], ['City', employee.city], ['State', employee.state], ['Emergency Contact', employee.emergency_contact || '-'], ['Emergency Phone', employee.emergency_phone || '-']].map(([l, v]) => (
                                <div key={l} className="border-b border-gray-100 pb-2 dark:border-gray-800">
                                    <dt className="text-gray-500">{l}</dt>
                                    <dd className="font-medium text-gray-900 dark:text-white">{v || '-'}</dd>
                                </div>
                            ))}
                        </dl></CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
