import { forwardRef } from 'react';
import { cn, getInitials } from '@/Lib/utils';

const Avatar = forwardRef(({ className, src, alt, name, size = 'md', ...props }, ref) => {
    const sizeClasses = {
        sm: 'h-8 w-8 text-xs',
        md: 'h-10 w-10 text-sm',
        lg: 'h-12 w-12 text-base',
        xl: 'h-16 w-16 text-lg',
    };

    return (
        <div
            ref={ref}
            className={cn(
                'relative inline-flex items-center justify-center overflow-hidden rounded-full bg-gray-200 font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300',
                sizeClasses[size],
                className,
            )}
            {...props}
        >
            {src ? (
                <img src={src} alt={alt || name} className="h-full w-full object-cover" />
            ) : (
                <span>{name ? getInitials(name) : '?'}</span>
            )}
        </div>
    );
});

Avatar.displayName = 'Avatar';

export { Avatar };
