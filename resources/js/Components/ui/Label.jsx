import { forwardRef } from 'react';
import { cn } from '@/Lib/utils';

const Label = forwardRef(({ className, children, required, ...props }, ref) => (
    <label
        ref={ref}
        className={cn(
            'text-sm font-medium leading-none text-gray-700 dark:text-gray-300 peer-disabled:cursor-not-allowed peer-disabled:opacity-70',
            className,
        )}
        {...props}
    >
        {children}
        {required && <span className="ml-0.5 text-red-500">*</span>}
    </label>
));

Label.displayName = 'Label';

export { Label };
