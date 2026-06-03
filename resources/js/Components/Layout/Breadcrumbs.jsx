import { usePage } from '@inertiajs/react';
import { cn } from '@/Lib/utils';

export default function Breadcrumbs({ className }) {
    const { url } = usePage();

    const segments = url
        ?.split('/')
        .filter(Boolean)
        .map((s, i, arr) => ({
            label: s.replace(/-/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()),
            href: '/' + arr.slice(0, i + 1).join('/'),
            isLast: i === arr.length - 1,
        })) || [];

    if (segments.length <= 1) return null;

    return (
        <nav className={cn('mb-4 flex items-center gap-1.5 text-sm', className)}>
            {segments.map((segment, i) => (
                <span key={segment.href} className="flex items-center gap-1.5">
                    {i > 0 && (
                        <svg className="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                        </svg>
                    )}
                    {segment.isLast ? (
                        <span className="font-medium text-gray-900 dark:text-white">{segment.label}</span>
                    ) : (
                        <a
                            href={segment.href}
                            className="text-gray-500 transition-colors hover:text-amber-600 dark:text-gray-400 dark:hover:text-amber-400"
                        >
                            {segment.label}
                        </a>
                    )}
                </span>
            ))}
        </nav>
    );
}
