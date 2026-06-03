import { createContext, useContext, useState } from 'react';
import { cn } from '@/Lib/utils';

const TabsContext = createContext();

function Tabs({ defaultValue, value, onValueChange, children, className }) {
    const [internalValue, setInternalValue] = useState(defaultValue);
    const currentValue = value !== undefined ? value : internalValue;

    const handleChange = (newValue) => {
        if (onValueChange) {
            onValueChange(newValue);
        } else {
            setInternalValue(newValue);
        }
    };

    return (
        <TabsContext.Provider value={{ value: currentValue, onValueChange: handleChange }}>
            <div className={cn('w-full', className)}>{children}</div>
        </TabsContext.Provider>
    );
}

function TabsList({ className, children }) {
    return (
        <div
            className={cn(
                'inline-flex h-10 items-center justify-center rounded-lg bg-gray-100 p-1 text-gray-500 dark:bg-gray-900 dark:text-gray-400',
                className,
            )}
        >
            {children}
        </div>
    );
}

function TabsTrigger({ className, value, children, ...props }) {
    const { value: selectedValue, onValueChange } = useContext(TabsContext);
    const isActive = selectedValue === value;

    return (
        <button
            type="button"
            onClick={() => onValueChange(value)}
            className={cn(
                'inline-flex items-center justify-center whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium transition-all focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
                isActive
                    ? 'bg-white text-gray-950 shadow-sm dark:bg-gray-800 dark:text-gray-50'
                    : 'hover:text-gray-700 dark:hover:text-gray-300',
                className,
            )}
            {...props}
        >
            {children}
        </button>
    );
}

function TabsContent({ className, value, children, ...props }) {
    const { value: selectedValue } = useContext(TabsContext);
    if (selectedValue !== value) return null;

    return (
        <div className={cn('mt-4', className)} {...props}>
            {children}
        </div>
    );
}

export { Tabs, TabsList, TabsTrigger, TabsContent };
