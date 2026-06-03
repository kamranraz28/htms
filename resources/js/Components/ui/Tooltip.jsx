import { useState, useRef } from 'react';
import { cn } from '@/Lib/utils';

function Tooltip({ children, content, side = 'top', className }) {
    const [show, setShow] = useState(false);
    const ref = useRef(null);

    const sideClasses = {
        top: 'bottom-full left-1/2 -translate-x-1/2 mb-2',
        bottom: 'top-full left-1/2 -translate-x-1/2 mt-2',
        left: 'right-full top-1/2 -translate-y-1/2 mr-2',
        right: 'left-full top-1/2 -translate-y-1/2 ml-2',
    };

    return (
        <div
            ref={ref}
            className="relative inline-flex"
            onMouseEnter={() => setShow(true)}
            onMouseLeave={() => setShow(false)}
        >
            {children}
            {show && content && (
                <div
                    className={cn(
                        'absolute z-50 whitespace-nowrap rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-medium text-white shadow-lg dark:bg-gray-100 dark:text-gray-900',
                        sideClasses[side],
                        className,
                    )}
                >
                    {content}
                    <div
                        className={cn(
                            'absolute h-2 w-2 rotate-45 bg-gray-900 dark:bg-gray-100',
                            side === 'top' && 'top-full left-1/2 -translate-x-1/2 -mt-1',
                            side === 'bottom' && 'bottom-full left-1/2 -translate-x-1/2 -mb-1',
                            side === 'left' && 'left-full top-1/2 -translate-y-1/2 -ml-1',
                            side === 'right' && 'right-full top-1/2 -translate-y-1/2 -mr-1',
                        )}
                    />
                </div>
            )}
        </div>
    );
}

export { Tooltip };
