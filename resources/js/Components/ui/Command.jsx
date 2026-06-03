import { useState, useRef, useEffect } from 'react';
import { cn } from '@/Lib/utils';

function Command({ children, className, ...props }) {
    return (
        <div
            className={cn(
                'flex h-full w-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white text-gray-950 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-50',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

function CommandInput({ className, placeholder = 'Search...', value, onChange, ...props }) {
    return (
        <div className="flex items-center border-b border-gray-200 px-4 dark:border-gray-800">
            <svg className="mr-2 h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
                value={value}
                onChange={onChange}
                placeholder={placeholder}
                className={cn(
                    'flex h-11 w-full rounded-md bg-transparent py-3 text-sm outline-none placeholder:text-gray-400 disabled:cursor-not-allowed disabled:opacity-50 dark:placeholder:text-gray-500',
                    className,
                )}
                {...props}
            />
        </div>
    );
}

function CommandList({ className, children, ...props }) {
    return (
        <div className={cn('max-h-[300px] overflow-y-auto overflow-x-hidden', className)} {...props}>
            {children}
        </div>
    );
}

function CommandEmpty({ className, children = 'No results found.', ...props }) {
    return (
        <div className={cn('py-6 text-center text-sm text-gray-500 dark:text-gray-400', className)} {...props}>
            {children}
        </div>
    );
}

function CommandGroup({ className, heading, children, ...props }) {
    return (
        <div className={cn('overflow-hidden p-1', className)} {...props}>
            {heading && (
                <div className="px-3 py-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">{heading}</div>
            )}
            {children}
        </div>
    );
}

function CommandItem({ className, onSelect, children, ...props }) {
    return (
        <button
            type="button"
            onClick={onSelect}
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

export { Command, CommandInput, CommandList, CommandEmpty, CommandGroup, CommandItem };
