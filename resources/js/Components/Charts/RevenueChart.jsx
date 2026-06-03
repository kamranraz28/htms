import { cn } from '@/Lib/utils';

export default function RevenueChart({ data = [], height = 250, className }) {
    if (data.length === 0) {
        return (
            <div className={cn('flex items-center justify-center text-gray-400 dark:text-gray-600', className)} style={{ height }}>
                <span className="text-sm">No data available</span>
            </div>
        );
    }

    const max = Math.max(...data.map((d) => d.revenue), 1);
    const chartHeight = height - 40;
    const padding = 20;
    const graphWidth = `calc(100% - ${padding * 2}px)`;
    const stepX = data.length > 1 ? `calc(${graphWidth} / ${data.length - 1})` : '0';

    const points = data.map((d, i) => ({
        x: i,
        y: (d.revenue / max) * chartHeight,
        label: d.label,
        revenue: d.revenue,
    }));

    const pathD = points
        .map((p, i) => {
            const x = `calc(${i} * ${stepX} + ${padding}px)`;
            const y = chartHeight - p.y;
            return `${i === 0 ? 'M' : 'L'} ${x} ${y}`;
        })
        .join(' ');

    return (
        <div className={cn('relative w-full', className)} style={{ height }}>
            {[0, 25, 50, 75, 100].map((pct) => (
                <div
                    key={pct}
                    className="absolute left-0 right-0 border-t border-dashed border-gray-200 dark:border-gray-800"
                    style={{ bottom: `${pct}%` }}
                >
                    <span className="absolute -left-1 -top-3 text-[10px] text-gray-400 dark:text-gray-500">
                        {Math.round((max * (100 - pct)) / 100)}
                    </span>
                </div>
            ))}

            <div className="absolute inset-0 flex items-end" style={{ padding: `0 ${padding}px` }}>
                <svg className="h-full w-full overflow-visible">
                    <path d={pathD} fill="none" stroke="#d4a853" strokeWidth="2" className="drop-shadow-sm" />
                    {points.map((p, i) => (
                        <circle
                            key={i}
                            cx={`calc(${i} * ${stepX} + ${padding}px)`}
                            cy={chartHeight - p.y}
                            r="3"
                            fill="#d4a853"
                            className="hover:r-5 transition-all cursor-pointer"
                        />
                    ))}
                </svg>
            </div>

            <div className="absolute -bottom-5 left-0 right-0 flex justify-between px-4">
                {data.filter((_, i) => data.length <= 12 || i % Math.ceil(data.length / 6) === 0).map((d, i) => (
                    <span key={i} className="text-[10px] text-gray-500 dark:text-gray-400 truncate">
                        {d.label?.length > 8 ? d.label.slice(0, 5) + '...' : d.label}
                    </span>
                ))}
            </div>
        </div>
    );
}
