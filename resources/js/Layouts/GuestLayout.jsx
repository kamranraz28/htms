import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';
import { useTheme } from '@/Providers/ThemeProvider';
import ThemeToggle from '@/Components/Layout/ThemeToggle';

export default function GuestLayout({ children }) {
    const { theme } = useTheme();

    return (
        <div className="relative min-h-screen overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute -top-40 -right-40 h-80 w-80 rounded-full bg-amber-500/10 blur-3xl dark:bg-amber-500/5" />
                <div className="absolute -bottom-40 -left-40 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl dark:bg-blue-500/5" />
                <div className="absolute top-1/2 left-1/2 h-96 w-96 -translate-x-1/2 -translate-y-1/2 rounded-full bg-amber-400/5 blur-3xl dark:bg-amber-400/5" />
            </div>

            <div className="absolute right-4 top-4">
                <ThemeToggle />
            </div>

            <div className="relative flex min-h-screen flex-col items-center justify-center px-4 py-12">
                <div className="mb-8 text-center">
                    <Link href="/" className="inline-flex items-center gap-3">
                        <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/20">
                            <span className="text-2xl font-bold text-white">S</span>
                        </div>
                        <div className="text-left">
                            <h1 className="text-xl font-bold text-gray-900 dark:text-white">SKS INN Resort</h1>
                            <p className="text-sm text-gray-500 dark:text-gray-400">Enterprise ERP System</p>
                        </div>
                    </Link>
                </div>

                <div className="w-full max-w-md rounded-2xl border border-gray-200/50 bg-white/80 p-8 shadow-xl backdrop-blur-xl dark:border-gray-800/50 dark:bg-gray-950/80">
                    {children}
                </div>
            </div>
        </div>
    );
}
