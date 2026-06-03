import { Card, CardContent } from './Card';
import { cn } from '@/Lib/utils';

function StatCard({ label, value, icon, color = 'amber', className }) {
    const colorClasses = {
        amber: 'text-amber-600 dark:text-amber-400',
        emerald: 'text-emerald-600 dark:text-emerald-400',
        blue: 'text-blue-600 dark:text-blue-400',
        red: 'text-red-600 dark:text-red-400',
        purple: 'text-purple-600 dark:text-purple-400',
    };

    return (
        <Card className={cn('p-4', className)}>
            <CardContent className="p-0">
                <div className="flex items-center gap-3">
                    {icon && (
                        <div className={cn(
                            'flex h-10 w-10 items-center justify-center rounded-lg',
                            color === 'amber' ? 'bg-amber-100 dark:bg-amber-900/30' : 'bg-gray-100 dark:bg-gray-800',
                            colorClasses[color],
                        )}>
                            {icon}
                        </div>
                    )}
                    <div>
                        <p className="text-xs font-medium text-gray-500 dark:text-gray-400">{label}</p>
                        <p className={cn('text-xl font-bold', colorClasses[color])}>{value}</p>
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}

export { StatCard };
