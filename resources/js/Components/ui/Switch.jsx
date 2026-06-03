import { forwardRef } from 'react';
import { cn } from '@/Lib/utils';

const Switch = forwardRef(({ className, checked, onCheckedChange, disabled, ...props }, ref) => {
    return (
        <button
            type="button"
            role="switch"
            aria-checked={checked}
            disabled={disabled}
            ref={ref}
            onClick={() => onCheckedChange?.(!checked)}
            className={cn(
                'peer inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus:ring-offset-gray-900',
                checked ? 'bg-amber-600' : 'bg-gray-300 dark:bg-gray-700',
                className,
            )}
            {...props}
        >
            <span
                className={cn(
                    'pointer-events-none block h-4 w-4 rounded-full bg-white shadow-lg ring-0 transition-transform',
                    checked ? 'translate-x-4' : 'translate-x-0',
                )}
            />
        </button>
    );
});

Switch.displayName = 'Switch';

export { Switch };
