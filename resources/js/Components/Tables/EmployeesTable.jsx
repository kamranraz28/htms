import { DataTable } from '@/Components/ui/DataTable';
import { Badge } from '@/Components/ui/Badge';
import { Button } from '@/Components/ui/Button';
import { Avatar } from '@/Components/ui/Avatar';
import { Link } from '@inertiajs/react';
import { formatDate } from '@/Lib/utils';

export default function EmployeesTable({ employees = [], onDelete }) {
    const columns = [
        { header: 'Employee', accessor: 'first_name', sortable: true, cell: (row) => {
            const fullName = [row.first_name, row.last_name].filter(Boolean).join(' ');
            return (
            <div className="flex items-center gap-2">
                <Avatar name={fullName} size="sm" />
                <div>
                    <Link href={`/hr/employees/${row.id}`} className="text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium text-sm">
                        {fullName}
                    </Link>
                    <p className="text-[10px] text-gray-500">{row.employee_code || `#${row.id}`}</p>
                </div>
            </div>
            );
        }},
        { header: 'Department', accessor: 'department', cell: (row) => row.department?.name || '-' },
        { header: 'Designation', accessor: 'designation', cell: (row) => row.designation?.name || '-' },
        { header: 'Email', accessor: 'email' },
        { header: 'Phone', accessor: 'phone' },
        { header: 'Status', accessor: 'employment_status', cell: (row) => (
            <Badge variant={row.employment_status === 'active' ? 'success' : row.employment_status === 'terminated' ? 'destructive' : 'secondary'}>
                {row.employment_status}
            </Badge>
        )},
        { header: 'Joining', accessor: 'joining_date', cell: (row) => row.joining_date ? formatDate(row.joining_date, 'short') : '-' },
        { header: 'Actions', cell: (row) => (
            <div className="flex gap-1">
                <Link href={`/hr/employees/${row.id}`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </Button>
                </Link>
                <Link href={`/hr/employees/${row.id}/edit`}>
                    <Button variant="ghost" size="sm">
                        <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </Button>
                </Link>
            </div>
        )},
    ];

    return <DataTable columns={columns} data={employees} searchPlaceholder="Search employees..." />;
}
