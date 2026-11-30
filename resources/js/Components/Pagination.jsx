import { Link } from '@inertiajs/react';

const text = (html) => html.replace('&laquo;', '«').replace('&raquo;', '»');

export default function Pagination({ links }) {
    if (links.length <= 3) return null;

    return (
        <nav className="mt-4 flex flex-wrap gap-1" aria-label="Pagination">
            {links.map((link, i) =>
                link.url ? (
                    <Link
                        key={i}
                        href={link.url}
                        preserveScroll
                        className={`rounded border px-3 py-2 text-sm ${link.active ? 'border-indigo-600 bg-indigo-600 text-white' : 'bg-white hover:bg-gray-50'}`}
                    >
                        {text(link.label)}
                    </Link>
                ) : (
                    <span key={i} className="rounded border bg-gray-50 px-3 py-2 text-sm text-gray-400">
                        {text(link.label)}
                    </span>
                ),
            )}
        </nav>
    );
}
