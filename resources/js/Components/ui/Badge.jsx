import { cn } from '@/Lib/utils';

const variants = {
    default: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
    secondary: 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
    destructive: 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-400',
    outline: 'border border-gray-300 text-gray-700 dark:border-gray-600 dark:text-gray-300',
    success: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-400',
    warning: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400',
};

function Badge({ className, variant = 'default', children, ...props }) {
    return (
        <span
            className={cn(
                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium transition-colors',
                variants[variant],
                className,
            )}
            {...props}
        >
            {children}
        </span>
    );
}

export { Badge, variants };
