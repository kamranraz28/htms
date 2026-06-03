import { cn } from '@/Lib/utils';

export default function BarChart({ data = [], height = 250, className, horizontal = false, showValues = false }) {
    if (data.length === 0) {
        return (
            <div className={cn('flex items-center justify-center text-gray-400 dark:text-gray-600', className)} style={{ height }}>
                <span className="text-sm">No data available</span>
            </div>
        );
    }

    const max = Math.max(...data.map((d) => d.value), 1);
    const chartHeight = height - 40;

    if (horizontal) {
        return (
            <div className={cn('w-full space-y-2', className)}>
                {data.map((d, i) => {
                    const pct = (d.value / max) * 100;
                    return (
                        <div key={i} className="flex items-center gap-3">
                            <span className="w-20 text-right text-xs text-gray-500 dark:text-gray-400 truncate">{d.label}</span>
                            <div className="flex-1 h-6 rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                <div
                                    className="h-full rounded-full transition-all duration-700 flex items-center justify-end px-2"
                                    style={{ width: `${pct}%`, backgroundColor: d.color || '#d4a853' }}
                                >
                                    {showValues && pct > 15 && (
                                        <span className="text-[10px] font-medium text-white">{d.value}</span>
                                    )}
                                </div>
                            </div>
                        </div>
                    );
                })}
            </div>
        );
    }

    return (
        <div className={cn('w-full', className)}>
            <div className="flex items-end gap-2" style={{ height: chartHeight }}>
                {data.map((d, i) => {
                    const pct = (d.value / max) * 100;
                    return (
                        <div key={i} className="group relative flex flex-1 flex-col items-center justify-end h-full">
                            {showValues && (
                                <span className="mb-1 text-[10px] font-medium text-gray-600 dark:text-gray-400">{d.value}</span>
                            )}
                            <div
                                className="w-full rounded-t-md transition-all duration-500 hover:opacity-80 cursor-pointer"
                                style={{
                                    height: `${pct}%`,
                                    backgroundColor: d.color || '#d4a853',
                                    minHeight: '4px',
                                }}
                            >
                                <div className="absolute -top-8 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-900 text-white text-xs rounded px-2 py-1 dark:bg-gray-100 dark:text-gray-900 whitespace-nowrap">
                                    {d.label}: {d.value}
                                </div>
                            </div>
                            {data.length <= 20 && (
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
