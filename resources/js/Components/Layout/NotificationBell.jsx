import { useState } from 'react';
import { cn } from '@/Lib/utils';
import { formatDateTime } from '@/Lib/utils';

const mockNotifications = [
    { id: 1, title: 'New booking', message: 'Room 204 booked by John Doe', time: new Date(), read: false, type: 'booking' },
    { id: 2, title: 'Check-out pending', message: 'Room 101 due for check-out today', time: new Date(Date.now() - 3600000), read: false, type: 'alert' },
    { id: 3, title: 'Low stock alert', message: 'Mineral water stock below threshold', time: new Date(Date.now() - 7200000), read: true, type: 'inventory' },
    { id: 4, title: 'New review', message: 'Guest left a 5-star review', time: new Date(Date.now() - 86400000), read: true, type: 'feedback' },
];

const typeIcons = {
    booking: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    alert: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z',
    inventory: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    feedback: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
    default: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
};

export default function NotificationBell({ className }) {
    const [open, setOpen] = useState(false);
    const notifications = mockNotifications;
    const unread = notifications.filter((n) => !n.read).length;

    return (
        <div className="relative">
            <button
                onClick={() => setOpen(!open)}
                className={cn(
                    'relative flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white',
                    className,
                )}
            >
                <svg className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                {unread > 0 && (
                    <span className="absolute -right-0.5 -top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white">
                        {unread}
                    </span>
                )}
            </button>

            {open && (
                <>
                    <div className="fixed inset-0 z-40" onClick={() => setOpen(false)} />
                    <div className="absolute right-0 z-50 mt-2 w-80 rounded-xl border border-gray-200 bg-white shadow-xl dark:border-gray-800 dark:bg-gray-950">
                        <div className="flex items-center justify-between border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                            <h3 className="text-sm font-semibold text-gray-900 dark:text-white">Notifications</h3>
                            {unread > 0 && (
                                <button className="text-xs text-amber-600 hover:text-amber-700 dark:text-amber-400">
                                    Mark all read
                                </button>
                            )}
                        </div>
                        <div className="max-h-80 overflow-y-auto">
                            {notifications.length === 0 ? (
                                <div className="flex flex-col items-center py-8 text-gray-500 dark:text-gray-400">
                                    <svg className="mb-2 h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p className="text-sm">No notifications</p>
                                </div>
                            ) : (
                                notifications.map((n) => (
                                    <button
                                        key={n.id}
                                        className={cn(
                                            'flex w-full gap-3 px-4 py-3 text-left transition-colors hover:bg-gray-50 dark:hover:bg-gray-900',
                                            !n.read && 'bg-amber-50/50 dark:bg-amber-900/10',
                                        )}
                                    >
                                        <div className={cn(
                                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg',
                                            n.read ? 'bg-gray-100 dark:bg-gray-800' : 'bg-amber-100 dark:bg-amber-900/30',
                                        )}>
                                            <svg className={cn('h-4 w-4', n.read ? 'text-gray-500' : 'text-amber-600 dark:text-amber-400')} fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d={typeIcons[n.type] || typeIcons.default} />
                                            </svg>
                                        </div>
                                        <div className="flex-1 min-w-0">
                                            <p className={cn('text-sm truncate', n.read ? 'text-gray-600 dark:text-gray-400' : 'font-medium text-gray-900 dark:text-white')}>
                                                {n.title}
                                            </p>
                                            <p className="text-xs text-gray-500 dark:text-gray-400 truncate">{n.message}</p>
                                            <p className="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5">{formatDateTime(n.time)}</p>
                                        </div>
                                        {!n.read && <span className="h-2 w-2 rounded-full bg-amber-500 mt-1.5" />}
                                    </button>
                                ))
                            )}
                        </div>
                        <div className="border-t border-gray-200 px-4 py-2 dark:border-gray-800">
                            <button className="w-full text-center text-xs text-amber-600 hover:text-amber-700 dark:text-amber-400">
                                View all notifications
                            </button>
                        </div>
                    </div>
                </>
            )}
        </div>
    );
}
