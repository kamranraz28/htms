import { cn } from '@/Lib/utils';

function Separator({ className, orientation = 'horizontal', ...props }) {
    return (
        <div
            className={cn(
                'shrink-0 bg-gray-200 dark:bg-gray-800',
                orientation === 'horizontal' ? 'h-px w-full' : 'h-full w-px',
                className,
            )}
            {...props}
        />
    );
}

export { Separator };
