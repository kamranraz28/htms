export function cn(...classes) {
    return classes.filter(Boolean).join(' ');
}

export function formatCurrency(amount, currency = 'INR') {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency,
        minimumFractionDigits: 2,
    }).format(amount || 0);
}

export function formatDate(date, format = 'medium') {
    if (!date) return '';
    const d = new Date(date);
    if (isNaN(d.getTime())) return '';
    const options =
        format === 'short'
            ? { day: '2-digit', month: '2-digit', year: 'numeric' }
            : format === 'long'
              ? { day: 'numeric', month: 'long', year: 'numeric' }
              : { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' };
    return d.toLocaleDateString('en-IN', options);
}

export function formatTime(date) {
    if (!date) return '';
    const d = new Date(date);
    if (isNaN(d.getTime())) return '';
    return d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
}

export function formatDateTime(date) {
    if (!date) return '';
    return `${formatDate(date)} ${formatTime(date)}`;
}

export function getStatusColor(status) {
    if (typeof status === 'number' || typeof status === 'boolean') {
        status = status ? 'active' : 'inactive';
    }
    const colors = {
        active: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
        inactive: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400',
        pending: 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
        confirmed: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        cancelled: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
        completed: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
        checked_in: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
        checked_out: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
        booked: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400',
        available: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
        occupied: 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
        maintenance: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
        dirty: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
        cleaning: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/30 dark:text-cyan-400',
        out_of_order: 'bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-400',
        paid: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
        unpaid: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
        partial: 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
        overdue: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
    };
    return colors[status?.toLowerCase()] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400';
}

export function getInitials(name) {
    if (!name) return '?';
    return name
        .split(' ')
        .map((n) => n[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
}

export function truncate(str, length = 50) {
    if (!str) return '';
    if (str.length <= length) return str;
    return str.slice(0, length) + '...';
}

export function generateId() {
    return Math.random().toString(36).substring(2, 11);
}

export function debounce(fn, delay = 300) {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn(...args), delay);
    };
}

export function classNames(...classes) {
    return classes.filter(Boolean).join(' ');
}

export function parseError(error) {
    if (typeof error === 'string') return error;
    if (error?.message) return error.message;
    return 'An unexpected error occurred';
}
