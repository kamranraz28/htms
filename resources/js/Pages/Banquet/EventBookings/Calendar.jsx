import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageHeader } from '@/Components/ui/PageHeader';
import { Card, CardContent } from '@/Components/ui/Card';
import { useState } from 'react';
import { formatDate } from '@/Lib/utils';

export default function Calendar({ bookings = [] }) {
    const [currentMonth, setCurrentMonth] = useState(new Date());
    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const firstDay = new Date(currentMonth.getFullYear(), currentMonth.getMonth(), 1).getDay();
    const daysInMonth = new Date(currentMonth.getFullYear(), currentMonth.getMonth() + 1, 0).getDate();
    const monthName = currentMonth.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

    const prevMonth = () => setCurrentMonth(new Date(currentMonth.getFullYear(), currentMonth.getMonth() - 1));
    const nextMonth = () => setCurrentMonth(new Date(currentMonth.getFullYear(), currentMonth.getMonth() + 1));

    const getBookingsForDay = (day) => {
        const dateStr = `${currentMonth.getFullYear()}-${String(currentMonth.getMonth() + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        return (bookings || []).filter((b) => {
            const bDate = b.event_date?.split(' ')[0];
            return bDate === dateStr;
        });
    };

    return (
        <AuthenticatedLayout header="Event Calendar">
            <PageHeader title="Event Calendar" description="View event bookings by date" />
            <Card glass>
                <CardContent className="p-6">
                    <div className="flex items-center justify-between mb-6">
                        <button onClick={prevMonth} className="p-2 hover:bg-gray-100 rounded-lg"><svg className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" /></svg></button>
                        <h2 className="text-lg font-semibold">{monthName}</h2>
                        <button onClick={nextMonth} className="p-2 hover:bg-gray-100 rounded-lg"><svg className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" /></svg></button>
                    </div>
                    <div className="grid grid-cols-7 gap-px bg-gray-200 dark:bg-gray-800 rounded-lg overflow-hidden">
                        {days.map((d) => (<div key={d} className="bg-gray-50 dark:bg-gray-900 p-2 text-center text-xs font-medium text-gray-500">{d}</div>))}
                        {Array.from({ length: firstDay }).map((_, i) => (<div key={`e-${i}`} className="bg-white dark:bg-gray-950 min-h-[100px] p-1" />))}
                        {Array.from({ length: daysInMonth }, (_, i) => i + 1).map((day) => {
                            const dayBookings = getBookingsForDay(day);
                            return (
                                <div key={day} className="bg-white dark:bg-gray-950 min-h-[100px] p-1 border-t border-gray-100 dark:border-gray-900">
                                    <span className="text-xs font-medium text-gray-700 dark:text-gray-300">{day}</span>
                                    <div className="mt-1 space-y-0.5">
                                        {dayBookings.slice(0, 2).map((b) => (
                                            <div key={b.id} className="text-[9px] px-1 py-0.5 rounded bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 truncate">
                                                {b.event_name}
                                            </div>
                                        ))}
                                        {dayBookings.length > 2 && <div className="text-[9px] text-gray-400">+{dayBookings.length - 2} more</div>}
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
