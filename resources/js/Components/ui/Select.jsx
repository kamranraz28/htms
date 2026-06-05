import { forwardRef } from 'react';
import { cn } from '@/Lib/utils';

const Select = forwardRef(({ className, label, error, options = [], placeholder, required, ...props }, ref) => {
    return (
        <div className="w-full">
            {label && (
                <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {label}{required && <span className="ml-0.5 text-red-500">*</span>}
                </label>
            )}
            <select
                ref={ref}
                className={cn(
                    'flex h-10 w-full rounded-lg border bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-0 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-gray-900 dark:text-gray-100',
                    error
                        ? 'border-red-500 focus:ring-red-500 dark:border-red-400'
                        : 'border-gray-300 focus:ring-amber-500 dark:border-gray-700 dark:focus:ring-amber-400',
                    className,
                )}
                {...props}
            >
                {placeholder && (
                    <option value="" disabled>
                        {placeholder}
                    </option>
                )}
                {options.map((opt) => (
                    <option key={opt.value} value={opt.value}>
                        {opt.label}
                    </option>
                ))}
            </select>
            {error && <p className="mt-1 text-xs text-red-500 dark:text-red-400">{error}</p>}
        </div>
    );
});

Select.displayName = 'Select';

export { Select };
