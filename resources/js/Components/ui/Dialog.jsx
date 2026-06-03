import { Fragment } from 'react';
import { Dialog as HeadlessDialog, DialogPanel, DialogTitle as HeadlessDialogTitle, Transition, TransitionChild } from '@headlessui/react';
import { cn } from '@/Lib/utils';

function Dialog({ open, onClose, children, className, size = 'md' }) {
    const sizes = {
        sm: 'sm:max-w-sm',
        md: 'sm:max-w-md',
        lg: 'sm:max-w-lg',
        xl: 'sm:max-w-xl',
        '2xl': 'sm:max-w-2xl',
        '3xl': 'sm:max-w-3xl',
        '4xl': 'sm:max-w-4xl',
        full: 'sm:max-w-[95vw]',
    };

    return (
        <Transition show={open} as={Fragment}>
            <HeadlessDialog as="div" className="relative z-50" onClose={onClose}>
                <TransitionChild
                    as={Fragment}
                    enter="ease-out duration-300"
                    enterFrom="opacity-0"
                    enterTo="opacity-100"
                    leave="ease-in duration-200"
                    leaveFrom="opacity-100"
                    leaveTo="opacity-0"
                >
                    <div className="fixed inset-0 bg-black/40 backdrop-blur-sm" />
                </TransitionChild>

                <div className="fixed inset-0 overflow-y-auto">
                    <div className="flex min-h-full items-center justify-center p-4">
                        <TransitionChild
                            as={Fragment}
                            enter="ease-out duration-300"
                            enterFrom="opacity-0 scale-95 translate-y-4"
                            enterTo="opacity-100 scale-100 translate-y-0"
                            leave="ease-in duration-200"
                            leaveFrom="opacity-100 scale-100 translate-y-0"
                            leaveTo="opacity-0 scale-95 translate-y-4"
                        >
                            <DialogPanel
                                className={cn(
                                    'w-full transform overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl transition-all dark:border-gray-800 dark:bg-gray-950',
                                    sizes[size],
                                    className,
                                )}
                            >
                                {children}
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </HeadlessDialog>
        </Transition>
    );
}

function DialogTitle({ className, children, ...props }) {
    return (
        <HeadlessDialogTitle
            as="h3"
            className={cn('text-lg font-semibold text-gray-900 dark:text-white', className)}
            {...props}
        >
            {children}
        </HeadlessDialogTitle>
    );
}

export { Dialog, DialogTitle };
