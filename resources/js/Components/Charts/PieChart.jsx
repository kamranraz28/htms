import { cn } from '@/Lib/utils';

export default function PieChart({ data = [], size = 200, className }) {
    if (data.length === 0) {
        return (
            <div className={cn('flex items-center justify-center text-gray-400', className)} style={{ width: size, height: size }}>
                <span className="text-sm">No data</span>
            </div>
        );
    }

    const total = data.reduce((sum, d) => sum + d.value, 0) || 1;
    const colors = data.map((d) => d.color || '#d4a853');
    const radius = size / 2 - 10;
    const circumference = 2 * Math.PI * radius;

    let cumulative = 0;
    const segments = data.map((d) => {
        const pct = d.value / total;
        const offset = cumulative * circumference;
        const length = pct * circumference;
        cumulative += pct;
        return { ...d, pct, offset, length };
    });

    return (
        <div className={cn('flex flex-col items-center', className)}>
            <svg width={size} height={size} viewBox={`0 0 ${size} ${size}`} className="-rotate-90">
                <circle cx={size / 2} cy={size / 2} r={radius} fill="none" stroke="#e5e7eb" strokeWidth="20" className="dark:stroke-gray-800" />
                {segments.map((seg, i) => {
                    const dashArray = `${seg.length} ${circumference - seg.length}`;
                    const dashOffset = -seg.offset;
                    return (
                        <circle
                            key={i}
                            cx={size / 2}
                            cy={size / 2}
                            r={radius}
                            fill="none"
                            stroke={colors[i]}
                            strokeWidth="20"
                            strokeDasharray={dashArray}
                            strokeDashoffset={dashOffset}
                            className="transition-all duration-700"
                        >
                            <title>{seg.label}: {seg.value} ({(seg.pct * 100).toFixed(1)}%)</title>
                        </circle>
                    );
                })}
            </svg>
            <div className="mt-4 grid grid-cols-2 gap-x-6 gap-y-2">
                {data.map((d, i) => (
                    <div key={i} className="flex items-center gap-2 text-xs">
                        <span className="h-2.5 w-2.5 rounded-full shrink-0" style={{ backgroundColor: colors[i] || '#d4a853' }} />
                        <span className="text-gray-600 dark:text-gray-400">{d.label}</span>
                        <span className="font-medium text-gray-900 dark:text-white">
                            {((d.value / total) * 100).toFixed(1)}%
                        </span>
                    </div>
                ))}
            </div>
        </div>
    );
}
