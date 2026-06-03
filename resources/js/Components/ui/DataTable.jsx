import { useState, useMemo } from 'react';
import { Table, TableHeader, TableBody, TableRow, TableHead, TableCell } from './Table';
import { Button } from './Button';
import { Input } from './Input';
import { cn } from '@/Lib/utils';

function DataTable({ columns, data, searchable = true, searchPlaceholder = 'Search...', pageSize = 10, className }) {
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(0);
    const [sortKey, setSortKey] = useState(null);
    const [sortDir, setSortDir] = useState('asc');

    const items = Array.isArray(data) ? data : (data?.data || []);
    const meta = !Array.isArray(data) && data ? { current_page: data.current_page, last_page: data.last_page, total: data.total, per_page: data.per_page } : null;

    const filtered = useMemo(() => {
        if (!search) return items;
        const q = search.toLowerCase();
        return items.filter((row) =>
            columns.some((col) => {
                const val = col.accessor ? row[col.accessor] : null;
                return val != null && String(val).toLowerCase().includes(q);
            }),
        );
    }, [items, search, columns]);

    const sorted = useMemo(() => {
        if (!sortKey) return filtered;
        return [...filtered].sort((a, b) => {
            const aVal = a[sortKey];
            const bVal = b[sortKey];
            if (aVal == null) return 1;
            if (bVal == null) return -1;
            if (aVal < bVal) return sortDir === 'asc' ? -1 : 1;
            if (aVal > bVal) return sortDir === 'asc' ? 1 : -1;
            return 0;
        });
    }, [filtered, sortKey, sortDir]);

    const totalPages = Math.ceil(sorted.length / pageSize);
    const paged = sorted.slice(page * pageSize, (page + 1) * pageSize);

    const handleSort = (key) => {
        if (sortKey === key) {
            setSortDir((d) => (d === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortKey(key);
            setSortDir('asc');
        }
    };

    return (
        <div className={cn('space-y-4', className)}>
            {searchable && (
                <div className="flex items-center justify-between gap-4">
                    <div className="relative flex-1 max-w-sm">
                        <svg className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <Input
                            value={search}
                            onChange={(e) => { setSearch(e.target.value); setPage(0); }}
                            placeholder={searchPlaceholder}
                            className="pl-10"
                        />
                    </div>
                </div>
            )}
            <div className="overflow-auto rounded-xl border border-gray-200 dark:border-gray-800">
                <Table>
                    <TableHeader>
                        <TableRow>
                            {columns.map((col) => (
                                <TableHead
                                    key={col.accessor || col.header}
                                    className={cn(col.sortable && 'cursor-pointer select-none', col.className)}
                                    onClick={col.sortable ? () => handleSort(col.accessor) : undefined}
                                >
                                    <div className="flex items-center gap-1">
                                        {col.header}
                                        {col.sortable && sortKey === col.accessor && (
                                            <svg className={cn('h-3 w-3', sortDir === 'desc' && 'rotate-180')} fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 15l7-7 7 7" />
                                            </svg>
                                        )}
                                    </div>
                                </TableHead>
                            ))}
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {paged.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={columns.length} className="py-12 text-center text-gray-500 dark:text-gray-400">
                                    No results found.
                                </TableCell>
                            </TableRow>
                        ) : (
                            paged.map((row, i) => (
                                <TableRow key={row.id || i}>
                                    {columns.map((col) => (
                                        <TableCell key={col.accessor || col.header} className={col.cellClassName}>
                                            {col.cell ? col.cell(row) : row[col.accessor]}
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>
            {totalPages > 1 && (
                <div className="flex items-center justify-between">
                    <p className="text-sm text-gray-500 dark:text-gray-400">
                        Page {page + 1} of {meta ? meta.last_page : totalPages} ({meta ? meta.total : sorted.length} total)
                    </p>
                    <div className="flex gap-2">
                        <Button variant="outline" size="sm" disabled={page === 0} onClick={() => setPage((p) => p - 1)}>
                            Previous
                        </Button>
                        <Button variant="outline" size="sm" disabled={page >= totalPages - 1} onClick={() => setPage((p) => p + 1)}>
                            Next
                        </Button>
                    </div>
                </div>
            )}
            {meta && (
                <p className="text-xs text-gray-400 text-center">
                    Showing {items.length} of {meta.total} records
                </p>
            )}
        </div>
    );
}

export { DataTable };
