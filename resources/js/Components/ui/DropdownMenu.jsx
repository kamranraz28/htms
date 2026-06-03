import { createContext, useContext, useState, useRef, useEffect } from 'react';
import { cn } from '@/Lib/utils';

const DropdownMenuContext = createContext();

function DropdownMenu({ children }) {
    const [open, setOpen] = useState(false);
    return (
        <DropdownMenuContext.Provider value={{ open, setOpen }}>
            <div className="relative inline-block text-left">{children}</div>
        </DropdownMenuContext.Provider>
    );
}

function DropdownMenuTrigger({ children, className, ...props }) {
    const { open, setOpen } = useContext(DropdownMenuContext);
    return (
        <button
            type="button"
            onClick={() => setOpen(!open)}
            className={cn('inline-flex items-center', className)}
            {...props}
        >
            {children}
        </button>
    );
}

function DropdownMenuContent({ children, className, align = 'right', ...props }) {
    const { open, setOpen } = useContext(DropdownMenuContext);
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
    }, [open, setOpen]);

    if (!open) return null;

    const alignClasses = {
        left: 'left-0 origin-top-left',
        right: 'right-0 origin-top-right',
    };

    return (
        <div
            ref={ref}
            className={cn(
                'absolute z-50 mt-2 min-w-[12rem] overflow-hidden rounded-xl border border-gray-200 bg-white p-1 shadow-lg animate-in fade-in-0 zoom-in-95 dark:border-gray-800 dark:bg-gray-950',
                alignClasses[align],
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

function DropdownMenuItem({ className, children, ...props }) {
    return (
        <button
            className={cn(
                'relative flex w-full cursor-pointer select-none items-center rounded-lg px-3 py-2 text-sm text-gray-700 outline-none transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white',
                className,
            )}
            {...props}
        >
            {children}
        </button>
    );
}

function DropdownMenuSeparator({ className }) {
    return <div className={cn('my-1 h-px bg-gray-200 dark:bg-gray-800', className)} />;
}

function DropdownMenuLabel({ className, children, ...props }) {
    return (
        <div className={cn('px-3 py-1.5 text-xs font-semibold text-gray-500 dark:text-gray-400', className)} {...props}>
            {children}
        </div>
    );
}

export { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem, DropdownMenuSeparator, DropdownMenuLabel };
