import { useState } from 'react';
import { Head } from '@inertiajs/react';
import Sidebar from '@/Components/Layout/Sidebar';
import TopNav from '@/Components/Layout/TopNav';
import MobileNav from '@/Components/Layout/MobileNav';
import Breadcrumbs from '@/Components/Layout/Breadcrumbs';

export default function AuthenticatedLayout({ header, children }) {
    const [sidebarCollapsed, setSidebarCollapsed] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);
    const [mobileNavOpen, setMobileNavOpen] = useState(false);

    return (
        <>
            <Head title={typeof header === 'string' ? header : undefined} />

            <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
                <Sidebar
                    collapsed={sidebarCollapsed}
                    onToggle={() => setSidebarCollapsed(!sidebarCollapsed)}
                    mobileOpen={mobileOpen}
                    onMobileClose={() => setMobileOpen(false)}
                />

                <div
                    className={`transition-all duration-300 ${
                        sidebarCollapsed ? 'lg:ml-16' : 'lg:ml-64'
                    }`}
                >
                    <TopNav
                        onMenuToggle={() => setMobileOpen(true)}
                        sidebarCollapsed={sidebarCollapsed}
                    />

                    <main className="p-4 pb-20 lg:pb-6 lg:p-6">
                        <div className="mx-auto max-w-7xl">
                            <Breadcrumbs />

                            {header && (
                                <div className="mb-6">
                                    <h1 className="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                                        {header}
                                    </h1>
                                </div>
                            )}

                            {children}
                        </div>
                    </main>
                </div>

                <MobileNav open={mobileNavOpen} onClose={() => setMobileNavOpen(false)} />
            </div>

            {!mobileNavOpen && (
                <button
                    onClick={() => setMobileNavOpen(true)}
                    className="fixed bottom-4 right-4 z-50 flex h-12 w-12 items-center justify-center rounded-full bg-amber-600 text-white shadow-lg lg:hidden"
                >
                    <svg className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            )}
        </>
    );
}
