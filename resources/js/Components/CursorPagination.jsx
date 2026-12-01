import { Link } from '@inertiajs/react';

export default function CursorPagination({ links }) {
    if (!links?.next && !links?.previous) return null;

    return (
        <nav className="flex flex-wrap items-center justify-between gap-3" aria-label="Pagination">
            {links.previous ? (
                <Link href={links.previous} preserveScroll className="inline-flex min-h-11 items-center rounded-md border bg-white px-4 font-semibold text-indigo-700 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Previous
                </Link>
            ) : <span />}
            {links.next && (
                <Link href={links.next} preserveScroll className="inline-flex min-h-11 items-center rounded-md border bg-white px-4 font-semibold text-indigo-700 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Next
                </Link>
            )}
        </nav>
    );
}
