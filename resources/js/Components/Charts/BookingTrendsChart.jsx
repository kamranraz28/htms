import { cn } from '@/Lib/utils';

export default function BookingTrendsChart({ data = [], height = 250, className }) {
    if (data.length === 0) {
        return (
            <div className={cn('flex items-center justify-center text-gray-400 dark:text-gray-600', className)} style={{ height }}>
                <span className="text-sm">No data available</span>
            </div>
        );
    }

    const maxBookings = Math.max(...data.map((d) => d.bookings), 1);
    const maxRevenue = Math.max(...data.map((d) => d.revenue || 0), 1);
    const chartHeight = height - 50;

    return (
        <div className={cn('w-full', className)}>
            <div className="flex items-end gap-2" style={{ height: chartHeight }}>
                {data.map((d, i) => {
                    const bookingPct = (d.bookings / maxBookings) * 100;
                    const revenuePct = ((d.revenue || 0) / maxRevenue) * 100;
                    return (
                        <div key={i} className="group relative flex flex-1 flex-col items-center justify-end h-full">
                            <div className="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-900 text-white text-xs rounded px-2 py-1 dark:bg-gray-100 dark:text-gray-900 whitespace-nowrap z-10">
                                {d.label}: {d.bookings} bookings{d.revenue ? ` | ₹${d.revenue.toLocaleString()}` : ''}
                            </div>
                            <div className="w-full flex flex-col items-center justify-end gap-0.5" style={{ height: `${Math.max(bookingPct, revenuePct)}%` }}>
                                <div
                                    className="w-full rounded-t-md transition-all duration-500 hover:opacity-80"
                                    style={{ height: `${revenuePct}%`, backgroundColor: '#d4a853', minHeight: '4px' }}
                                />
                                <div
                                    className="w-full rounded-t-md transition-all duration-500 hover:opacity-80"
                                    style={{ height: `${bookingPct}%`, backgroundColor: '#1a2332', minHeight: '4px' }}
                                />
                            </div>
                            {data.length <= 31 && (
                                <span className="mt-1 text-[10px] text-gray-500 dark:text-gray-400 truncate w-full text-center">
                                    {d.label?.length > 5 ? d.label.slice(0, 3) : d.label}
                                </span>
                            )}
                        </div>
                    );
                })}
            </div>
            <div className="mt-3 flex items-center justify-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                <div className="flex items-center gap-1">
                    <span className="h-2.5 w-2.5 rounded-sm bg-[#1a2332]" />
                    Bookings
                </div>
                <div className="flex items-center gap-1">
                    <span className="h-2.5 w-2.5 rounded-sm bg-[#d4a853]" />
                    Revenue
                </div>
            </div>
        </div>
    );
}
