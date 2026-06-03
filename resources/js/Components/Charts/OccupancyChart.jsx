import { cn } from '@/Lib/utils';

export default function OccupancyChart({ data = [], height = 250, className }) {
    if (data.length === 0) {
        return (
            <div className={cn('flex items-center justify-center text-gray-400 dark:text-gray-600', className)} style={{ height }}>
                <span className="text-sm">No data available</span>
            </div>
        );
    }

    const max = Math.max(...data.map((d) => d.value), 1);
    const chartHeight = height - 40;

    return (
        <div className={cn('w-full', className)}>
            <div className="flex items-end gap-1" style={{ height: chartHeight }}>
                {data.map((d, i) => {
                    const pct = (d.value / max) * 100;
                    return (
                        <div key={i} className="group relative flex flex-1 flex-col items-center justify-end h-full">
                            <div className="absolute -top-6 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-900 text-white text-xs rounded px-2 py-1 dark:bg-gray-100 dark:text-gray-900 whitespace-nowrap">
                                {d.label}: {d.value}%
                            </div>
                            <div
                                className="w-full rounded-t-md transition-all duration-500 hover:opacity-80"
                                style={{
                                    height: `${pct}%`,
                                    background: d.color || (d.value > 80 ? '#22c55e' : d.value > 60 ? '#eab308' : d.value > 40 ? '#f97316' : '#ef4444'),
                                    minHeight: '4px',
                                }}
                            />
                            {data.length <= 31 && (
                                <span className="mt-1 text-[10px] text-gray-500 dark:text-gray-400 truncate w-full text-center">
                                    {d.label?.length > 5 ? d.label.slice(0, 3) : d.label}
                                </span>
                            )}
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
