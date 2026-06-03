import { Card, CardContent } from './Card';
import { cn } from '@/Lib/utils';

function KPI_Card({ title, value, subtitle, icon, trend, trendValue, color = 'amber', className, ...props }) {
    const colors = {
        amber: 'from-amber-500/20 to-amber-600/10 border-amber-200/50 dark:border-amber-800/50',
        emerald: 'from-emerald-500/20 to-emerald-600/10 border-emerald-200/50 dark:border-emerald-800/50',
        blue: 'from-blue-500/20 to-blue-600/10 border-blue-200/50 dark:border-blue-800/50',
        red: 'from-red-500/20 to-red-600/10 border-red-200/50 dark:border-red-800/50',
        purple: 'from-purple-500/20 to-purple-600/10 border-purple-200/50 dark:border-purple-800/50',
        cyan: 'from-cyan-500/20 to-cyan-600/10 border-cyan-200/50 dark:border-cyan-800/50',
    };

    const accentColors = {
        amber: 'bg-amber-500',
        emerald: 'bg-emerald-500',
        blue: 'bg-blue-500',
        red: 'bg-red-500',
        purple: 'bg-purple-500',
        cyan: 'bg-cyan-500',
    };

    return (
        <Card glass className={cn('relative overflow-hidden', className)} {...props}>
            <div className={cn('absolute inset-0 bg-gradient-to-br opacity-50', colors[color])} />
            <CardContent className="relative p-5">
                <div className="flex items-start justify-between">
                    <div className="space-y-1">
                        <p className="text-sm font-medium text-gray-500 dark:text-gray-400">{title}</p>
                        <p className="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{value}</p>
                        {subtitle && (
                            <p className="text-xs text-gray-500 dark:text-gray-400">{subtitle}</p>
                        )}
                    </div>
                    {icon && (
                        <div className={cn('flex h-12 w-12 items-center justify-center rounded-xl', color === 'amber' ? 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400')}>
                            {icon}
                        </div>
                    )}
                </div>
                {trend !== undefined && (
                    <div className="mt-3 flex items-center gap-1">
                        <div className={cn('h-1 w-16 rounded-full', accentColors[color])} style={{ width: `${Math.min(trend, 100)}%` }} />
                        <span className={cn(
                            'text-xs font-medium',
                            trendValue > 0 ? 'text-emerald-600 dark:text-emerald-400' : trendValue < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500',
                        )}>
                            {trendValue > 0 ? '+' : ''}{trendValue}%
                        </span>
                    </div>
                )}
            </CardContent>
        </Card>
    );
}

export { KPI_Card };
