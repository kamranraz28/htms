import { Fragment } from 'react';
import { Dialog, DialogPanel, Transition, TransitionChild } from '@headlessui/react';
import { cn } from '@/Lib/utils';

function Sheet({ open, onClose, children, side = 'right', size = 'md' }) {
    const sizes = {
        sm: 'max-w-sm',
        md: 'max-w-md',
        lg: 'max-w-lg',
        xl: 'max-w-xl',
        '2xl': 'max-w-2xl',
        full: 'max-w-[95vw]',
    };

    const sideClasses = {
        left: 'left-0 inset-y-0',
        right: 'right-0 inset-y-0',
        top: 'top-0 inset-x-0',
        bottom: 'bottom-0 inset-x-0',
    };

    const transitionFrom = {
        left: '-translate-x-full',
        right: 'translate-x-full',
        top: '-translate-y-full',
        bottom: 'translate-y-full',
    };

    const transitionTo = {
        left: 'translate-x-0',
        right: 'translate-x-0',
        top: 'translate-y-0',
        bottom: 'translate-y-0',
    };

    const isHorizontal = side === 'left' || side === 'right';

    return (
        <Transition show={open} as={Fragment}>
            <Dialog as="div" className="relative z-50" onClose={onClose}>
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

                <div className={`fixed ${sideClasses[side]} z-40 flex`}>
                    <TransitionChild
                        as={Fragment}
                        enter="transform transition ease-out duration-300"
                        enterFrom={transitionFrom[side]}
                        enterTo={transitionTo[side]}
                        leave="transform transition ease-in duration-200"
                        leaveFrom={transitionTo[side]}
                        leaveTo={transitionFrom[side]}
                    >
                        <DialogPanel
                            className={cn(
                                'h-full w-full overflow-y-auto border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-950',
                                isHorizontal ? `${sizes[size]} border-r` : 'w-full',
                                className,
                            )}
                        >
                            {children}
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </Dialog>
        </Transition>
    );
}

export { Sheet };
