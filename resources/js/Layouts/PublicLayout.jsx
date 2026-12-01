import { useEffect, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';

const navLinks = [
    { label: 'Home', route: 'home' },
    { label: 'Latest', route: 'latest' },
    { label: 'Trending', route: 'trending' },
    { label: 'Breaking', route: 'breaking' },
    { label: 'Videos', href: '/videos' },
    { label: 'Gallery', href: '/gallery' },
];

const footerLinks = [
    { label: 'About Us', href: '/about' },
    { label: 'Contact Us', href: '/contact' },
    { label: 'FAQ', href: '/faq' },
    { label: 'Privacy Policy', href: '/privacy-policy' },
    { label: 'Terms & Conditions', href: '/terms' },
];

export default function PublicLayout({ children }) {
    const { auth, appName, categories = [], term: searchTerm = '' } = usePage().props;
    const [menuOpen, setMenuOpen] = useState(false);
    const [query, setQuery] = useState('');

    useEffect(() => setQuery(searchTerm), [searchTerm]);

    const submitSearch = (e) => {
        e.preventDefault();
        router.get(route('search'), { q: query.trim() }, { preserveScroll: false });
    };

    return (
        <div className="flex min-h-screen flex-col bg-gray-50 text-gray-900">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2"
            >
                Skip to content
            </a>

            <header className="sticky top-0 z-40 border-b bg-white">
                <div className="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
                    <Link href="/" className="text-xl font-bold text-indigo-700">
                        {appName}
                    </Link>

                    <nav className="hidden items-center gap-5 md:flex" aria-label="Main">
                        {navLinks.map((l) => (
                            <Link key={l.route || l.href} href={l.route ? route(l.route) : l.href} className="text-sm font-medium hover:text-indigo-700">
                                {l.label}
                            </Link>
                        ))}
                    </nav>

                    <div className="flex items-center gap-3">
                        <form onSubmit={submitSearch} role="search" className="hidden items-end gap-2 sm:flex">
                            <label htmlFor="desktop-search" className="sr-only">Search news</label>
                            <input
                                id="desktop-search"
                                type="search"
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                                placeholder="Search news..."
                                aria-label="Search news"
                                className="w-44 rounded-md border-gray-300 text-sm"
                            />
                            <button type="submit" className="inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-3 text-sm font-semibold text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">Search</button>
                        </form>
                        {auth?.user ? (
                            <Link href="/account/favourites" className="text-sm font-medium">
                                My Account
                            </Link>
                        ) : (
                            <Link href="/login" className="text-sm font-medium">
                                Login
                            </Link>
                        )}
                        <button
                            type="button"
                            className="inline-flex h-11 w-11 items-center justify-center rounded md:hidden"
                            aria-label="Toggle menu"
                            aria-expanded={menuOpen}
                            onClick={() => setMenuOpen((v) => !v)}
                        >
                            <svg className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                {categories.length > 0 && (
                    <div className="border-t bg-gray-100">
                        <ul className="mx-auto flex max-w-6xl gap-4 overflow-x-auto px-4 py-2 text-sm">
                            {categories.map((c) => (
                                <li key={c.id} className="shrink-0">
                                    <Link href={route('category.show', c.slug)} className="hover:text-indigo-700">
                                        {c.name}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>
                )}

                {menuOpen && (
                    <nav className="border-t bg-white px-4 py-2 md:hidden" aria-label="Mobile">
                        <form onSubmit={submitSearch} role="search" className="flex gap-2 py-2">
                            <label htmlFor="mobile-search" className="sr-only">Search news</label>
                            <input id="mobile-search" type="search" value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Search news..." className="min-w-0 flex-1 rounded-md border-gray-300" />
                            <button type="submit" className="inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-3 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Search</button>
                        </form>
                        {navLinks.map((l) => (
                            <Link key={l.route || l.href} href={l.route ? route(l.route) : l.href} className="block py-3 text-base">
                                {l.label}
                            </Link>
                        ))}
                    </nav>
                )}
            </header>

            <main id="main" className="mx-auto w-full max-w-6xl flex-1 px-4 py-6">
                {children}
            </main>

            <footer className="border-t bg-white">
                <div className="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-6 text-sm sm:flex-row sm:items-center sm:justify-between">
                    <p>&copy; {new Date().getFullYear()} {appName}</p>
                    <ul className="flex flex-wrap gap-x-4 gap-y-2">
                        {footerLinks.map((l) => (
                            <li key={l.href}>
                                <Link href={l.href} className="hover:text-indigo-700">{l.label}</Link>
                            </li>
                        ))}
                    </ul>
                </div>
            </footer>
        </div>
    );
}
