import { useState } from 'react';
import { cn } from '@/Lib/utils';

const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const days = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];

function Calendar({ selected, onSelect, className, minDate, maxDate }) {
    const [viewDate, setViewDate] = useState(selected || new Date());
    const year = viewDate.getFullYear();
    const month = viewDate.getMonth();

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();

    const isSelected = (day) => {
        if (!selected) return false;
        return selected.getDate() === day && selected.getMonth() === month && selected.getFullYear() === year;
    };

    const isToday = (day) => {
        return today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;
    };

    const isDisabled = (day) => {
        const date = new Date(year, month, day);
        if (minDate && date < minDate) return true;
        if (maxDate && date > maxDate) return true;
        return false;
    };

    const prevMonth = () => setViewDate(new Date(year, month - 1, 1));
    const nextMonth = () => setViewDate(new Date(year, month + 1, 1));

    const handleSelect = (day) => {
        if (isDisabled(day)) return;
        onSelect?.(new Date(year, month, day));
    };

    const daysArray = [];
    for (let i = 0; i < firstDay; i++) {
        daysArray.push(<div key={`empty-${i}`} />);
    }
    for (let d = 1; d <= daysInMonth; d++) {
        daysArray.push(
            <button
                key={d}
                type="button"
                disabled={isDisabled(d)}
                onClick={() => handleSelect(d)}
                className={cn(
                    'flex h-8 w-8 items-center justify-center rounded-lg text-sm transition-colors',
                    isSelected(d) && 'bg-amber-600 text-white',
                    !isSelected(d) && isToday(d) && 'border border-amber-500 text-amber-600',
                    !isSelected(d) && !isToday(d) && 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800',
                    isDisabled(d) && 'cursor-not-allowed opacity-40',
                )}
            >
                {d}
            </button>,
        );
    }

    return (
        <div className={cn('w-full', className)}>
            <div className="flex items-center justify-between px-1 pb-2">
                <button
                    type="button"
                    onClick={prevMonth}
                    className="flex h-7 w-7 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <span className="text-sm font-medium text-gray-900 dark:text-white">
                    {months[month]} {year}
                </span>
                <button
                    type="button"
                    onClick={nextMonth}
                    className="flex h-7 w-7 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
            <div className="grid grid-cols-7 gap-1">
                {days.map((d) => (
                    <div key={d} className="flex h-8 w-8 items-center justify-center text-xs font-medium text-gray-500">
                        {d}
                    </div>
                ))}
                {daysArray}
            </div>
        </div>
    );
}

export { Calendar };
