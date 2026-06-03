import { cn } from '@/Lib/utils';

function Progress({ className, value = 0, max = 100, color = 'amber', ...props }) {
    const percentage = Math.min(Math.max((value / max) * 100, 0), 100);
    const colorClasses = {
        amber: 'bg-amber-500',
        emerald: 'bg-emerald-500',
        blue: 'bg-blue-500',
        red: 'bg-red-500',
        purple: 'bg-purple-500',
    };

    return (
        <div
            className={cn(
                'h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-800',
                className,
            )}
            {...props}
        >
            <div
                className={cn(
                    'h-full rounded-full transition-all duration-500 ease-out',
                    colorClasses[color] || colorClasses.amber,
                )}
                style={{ width: `${percentage}%` }}
            />
        </div>
    );
}

export { Progress };
