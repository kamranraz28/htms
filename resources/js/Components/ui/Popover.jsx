import { useState, useRef, useEffect } from 'react';
import { cn } from '@/Lib/utils';

function Popover({ children, className }) {
    const [open, setOpen] = useState(false);
    const ref = useRef(null);

    useEffect(() => {
        function handleClickOutside(event) {
            if (ref.current && !ref.current.contains(event.target)) {
                setOpen(false);
            }
        }
        if (open) {
            document.addEventListener('mousedown', handleClickOutside);
            return () => document.removeEventListener('mousedown', handleClickOutside);
        }
    }, [open]);

    return (
        <div ref={ref} className={cn('relative inline-block', className)}>
            {typeof children === 'function' ? children({ open, setOpen }) : children}
        </div>
    );
}

function PopoverTrigger({ children, className, onClick, ...props }) {
    return (
        <button type="button" className={className} {...props}>
            {children}
        </button>
    );
}

function PopoverContent({ children, className, align = 'center', open, ...props }) {
    if (!open) return null;

    const alignClasses = {
        start: 'left-0',
        center: 'left-1/2 -translate-x-1/2',
        end: 'right-0',
    };

    return (
        <div
            className={cn(
                'absolute z-50 mt-2 min-w-[8rem] overflow-hidden rounded-xl border border-gray-200 bg-white p-4 shadow-lg animate-in fade-in-0 zoom-in-95 dark:border-gray-800 dark:bg-gray-950',
                alignClasses[align],
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

export { Popover, PopoverTrigger, PopoverContent };
