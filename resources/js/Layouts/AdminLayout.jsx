import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';

const links = [
    ['Dashboard', '/admin'],
    ['Articles', '/admin/articles'],
    ['Categories', '/admin/categories'],
    ['Tags', '/admin/tags'],
    ['Authors', '/admin/authors'],
    ['Comments', '/admin/comments'],
    ['Gallery', '/admin/gallery'],
    ['Videos', '/admin/videos'],
    ['Banners', '/admin/banners'],
    ['Users', '/admin/users'],
    ['Messages', '/admin/messages'],
    ['Pages', '/admin/pages'],
    ['FAQs', '/admin/faqs'],
    ['Settings', '/admin/settings'],
    ['Subscribers', '/admin/subscribers'],
];

export default function AdminLayout({ title, children }) {
    const page = usePage();
    const { auth, site, flash, unreadMessages = 0, pendingComments = 0 } = page.props;
    const [open, setOpen] = useState(false);

    const isActive = (href) => (href === '/admin' ? page.url === href : page.url.startsWith(href));

    return (
        <div className="min-h-screen bg-gray-100 md:flex">
            <aside className={`${open ? 'block' : 'hidden'} w-full bg-gray-900 text-gray-200 md:block md:w-60`}>
                <div className="px-4 py-4 text-lg font-bold text-white">{site?.name} Admin</div>
                <nav aria-label="Admin" className="pb-4">
                    {links.map(([label, href]) => (
                        <Link
                            key={href}
                            href={href}
                            className={`block px-4 py-3 text-sm hover:bg-gray-800 ${isActive(href) ? 'bg-gray-800 font-semibold text-white' : ''}`}
                        >
                            {label}{label === 'Messages' && unreadMessages > 0 && <span className="ml-2 rounded-full bg-red-500 px-2 py-0.5 text-xs text-white">{unreadMessages}</span>}{label === 'Comments' && pendingComments > 0 && <span className="ml-2 rounded-full bg-yellow-500 px-2 py-0.5 text-xs text-white">{pendingComments}</span>}
                        </Link>
                    ))}
                </nav>
            </aside>

            <div className="min-w-0 flex-1">
                <header className="flex items-center justify-between border-b bg-white px-4 py-3">
                    <div className="flex items-center gap-3">
                        <button
                            type="button"
                            className="inline-flex h-11 w-11 items-center justify-center rounded md:hidden"
                            aria-label="Toggle admin menu"
                            aria-expanded={open}
                            onClick={() => setOpen((v) => !v)}
                        >
                            <svg className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path strokeLinecap="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h1 className="text-lg font-semibold">{title}</h1>
                    </div>
                    <div className="flex items-center gap-4 text-sm">
                        <span className="hidden sm:inline">{auth?.user?.name}</span>
                        <Link href="/" className="hover:underline">View site</Link>
                        <Link href={route('logout')} method="post" as="button" className="hover:underline">
                            Logout
                        </Link>
                    </div>
                </header>

                <main className="p-4 md:p-6">
                    {flash?.success && (
                        <div role="status" className="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">
                            {flash.success}
                        </div>
                    )}
                    {flash?.error && <div role="alert" className="mb-4 rounded bg-red-100 px-4 py-3 text-red-800">{flash.error}</div>}
                    {children}
                </main>
            </div>
        </div>
    );
}
