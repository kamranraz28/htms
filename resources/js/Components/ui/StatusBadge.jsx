import { Badge } from './Badge';
import { getStatusColor, cn } from '@/Lib/utils';

function StatusBadge({ status, className, ...props }) {
    const label = typeof status === 'number' || typeof status === 'boolean'
        ? (status ? 'active' : 'inactive')
        : (status?.replace(/_/g, ' ') || 'unknown');
    return (
        <Badge className={cn(getStatusColor(status), 'capitalize', className)} {...props}>
            <span className="mr-1.5 inline-block h-1.5 w-1.5 rounded-full bg-current" />
            {label}
        </Badge>
    );
}

export { StatusBadge };
