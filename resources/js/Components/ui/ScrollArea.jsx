import { forwardRef } from 'react';
import { cn } from '@/Lib/utils';

const ScrollArea = forwardRef(({ className, children, ...props }, ref) => {
    return (
        <div
            ref={ref}
            className={cn(
                'overflow-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-700',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
});

ScrollArea.displayName = 'ScrollArea';

export { ScrollArea };
