import { useEffect, useRef, useState } from 'react';
import { Link, router, useForm, usePage } from '@inertiajs/react';
import Dropdown from '@/Components/Dropdown';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink';
import Recaptcha from '@/Components/Recaptcha';

const navLinks = [
    { label: 'Home', route: 'home' },
    { label: 'Latest', route: 'latest' },
    { label: 'Trending', route: 'trending' },
    { label: 'Breaking', route: 'breaking' },
    { label: 'Videos', route: 'videos.index' },
    { label: 'Gallery', route: 'gallery.index' },
    { label: 'Categories', route: 'categories.index' },
];

export default function PublicLayout({ children }) {
    const { auth, site, categories = [], pages = [], term: searchTerm = '', flash = {} } = usePage().props;
    const [menuOpen, setMenuOpen] = useState(false);
    const [accountOpen, setAccountOpen] = useState(false);
    const accountMenuRef = useRef(null);
    const [query, setQuery] = useState('');
    const [recaptchaReset, setRecaptchaReset] = useState(0);
    const [newsletterRecaptchaActive, setNewsletterRecaptchaActive] = useState(false);
    const newsletter = useForm({ email: '', recaptcha_token: '' });

    useEffect(() => setQuery(searchTerm), [searchTerm]);

    useEffect(() => {
        const closeAccountMenu = (event) => {
            if (event.key === 'Escape' || (accountMenuRef.current && !accountMenuRef.current.contains(event.target))) {
                setAccountOpen(false);
            }
        };

        document.addEventListener('keydown', closeAccountMenu);
        document.addEventListener('mousedown', closeAccountMenu);

        return () => {
            document.removeEventListener('keydown', closeAccountMenu);
            document.removeEventListener('mousedown', closeAccountMenu);
        };
    }, []);

    useEffect(() => router.on('navigate', () => setAccountOpen(false)), []);

    const accountLinks = [
        ...(auth?.user?.is_admin ? [{ label: 'Admin panel', href: route('admin.dashboard') }] : []),
        { label: 'My favourites', href: route('account.favourites') },
        { label: 'Profile', href: route('profile.edit') },
    ];

    const submitSearch = (e) => {
        e.preventDefault();
        router.get(route('search'), { q: query.trim() }, { preserveScroll: false });
    };

    const submitNewsletter = (e) => {
        e.preventDefault();
        newsletter.post(route('newsletter.subscribe'), {
            preserveScroll: true,
            onSuccess: () => newsletter.reset(),
            onFinish: () => { newsletter.reset('recaptcha_token'); setRecaptchaReset((value) => value + 1); },
        });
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
                    <Link href={route('home')} className="text-xl font-bold text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        {site?.name}
                    </Link>

                    <nav className="hidden items-center gap-5 md:flex" aria-label="Main">
                        {navLinks.map((l) => (
                            <Link key={l.route || l.href} href={l.route ? route(l.route) : l.href} className="text-sm font-medium hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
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
                        {!auth?.user ? <div className="flex items-center gap-3"><Link href={route('login')} className="text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Login</Link><Link href={route('register')} className="text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Register</Link></div> : <div ref={accountMenuRef} className="relative hidden sm:block"><button type="button" onClick={() => setAccountOpen((value) => !value)} aria-expanded={accountOpen} aria-haspopup="menu" className="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">{auth.user.name}<span className="ml-2" aria-hidden="true">⌄</span></button>{accountOpen && <div role="menu" className="absolute right-0 z-50 mt-1 w-48 rounded-md border bg-white py-1 shadow-lg">{accountLinks.map((item) => <Dropdown.Link key={item.label} href={item.href}>{item.label}</Dropdown.Link>)}<Dropdown.Link href={route('logout')} method="post" as="button">Logout</Dropdown.Link></div>}</div>}
                        <button
                            type="button"
                            className="inline-flex h-11 w-11 items-center justify-center rounded focus:outline-none focus:ring-2 focus:ring-indigo-500 md:hidden"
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
                                    <Link href={route('category.show', c.slug)} className="hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
                            <Link key={l.route || l.href} href={l.route ? route(l.route) : l.href} className="block py-3 text-base focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                {l.label}
                            </Link>
                        ))}
                        {!auth?.user ? <><Link href={route('login')} className="block py-3 text-base focus:outline-none focus:ring-2 focus:ring-indigo-500">Login</Link><Link href={route('register')} className="block py-3 text-base focus:outline-none focus:ring-2 focus:ring-indigo-500">Register</Link></> : <div className="border-t py-2"><p className="py-2 text-sm font-semibold">{auth.user.name}</p>{accountLinks.map((item) => <ResponsiveNavLink key={item.label} href={item.href}>{item.label}</ResponsiveNavLink>)}<ResponsiveNavLink href={route('logout')} method="post" as="button">Logout</ResponsiveNavLink></div>}
                    </nav>
                )}
            </header>

            <main id="main" className="mx-auto w-full max-w-6xl flex-1 px-4 py-6">
                {children}
            </main>

            <footer className="border-t bg-white">
                <div className="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 text-sm sm:flex-row sm:items-start sm:justify-between">
                    <div className="space-y-2"><p>&copy; {new Date().getFullYear()} {site?.name}</p>{site?.footer_text && <p className="max-w-sm text-gray-600">{site.footer_text}</p>}<nav className="flex flex-wrap gap-x-4 gap-y-2" aria-label="Footer"><Link href={route('faq')} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">FAQ</Link><Link href={route('contact.create')} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Contact</Link><Link href={route('videos.index')} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Videos</Link><Link href={route('gallery.index')} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Gallery</Link><Link href={route('categories.index')} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Categories</Link>{pages.map((page) => <Link key={page.id} href={route('page.show', page.slug)} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">{page.title}</Link>)}</nav><nav className="flex flex-wrap gap-4" aria-label="Social links">{Object.entries(site?.social || {}).filter(([, url]) => url).map(([name, url]) => <a key={name} href={url} target="_blank" rel="noopener noreferrer" aria-label={`Follow us on ${name}`} className="underline focus:outline-none focus:ring-2 focus:ring-indigo-500">{name === 'x' ? 'X' : name[0].toUpperCase() + name.slice(1)}</a>)}</nav></div>
                    <form onSubmit={submitNewsletter} className="w-full max-w-sm space-y-2">
                        <label htmlFor="newsletter-email" className="font-semibold">Get the latest news</label>
                        {site?.recaptcha_site_key && newsletterRecaptchaActive && <Recaptcha onToken={(token) => newsletter.setData('recaptcha_token', token)} resetSignal={recaptchaReset} />}<div className="flex gap-2"><input id="newsletter-email" type="email" value={newsletter.data.email} onFocus={() => setNewsletterRecaptchaActive(true)} onChange={(e) => { setNewsletterRecaptchaActive(true); newsletter.setData('email', e.target.value); }} placeholder="name@domain.test" className="min-w-0 flex-1 rounded-md border-gray-300" required /><button type="submit" disabled={newsletter.processing} className="min-h-11 rounded-md bg-indigo-700 px-3 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Subscribe</button></div>
                        {(newsletter.errors.email || flash.newsletter) && <p className={newsletter.errors.email ? 'text-red-600' : 'text-green-600'}>{newsletter.errors.email || flash.newsletter}</p>}
                    </form>
                </div>
            </footer>
        </div>
    );
}
