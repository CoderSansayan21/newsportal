import { Link } from '@inertiajs/react';

export default function SectionHeading({ children, href, linkLabel = 'View all', id }) {
    return (
        <div className="mb-4 flex items-center justify-between gap-4">
            <h2 id={id} className="text-xl font-bold sm:text-2xl">{children}</h2>
            {href && (
                <Link href={href} className="inline-flex min-h-11 items-center text-sm font-semibold text-indigo-700 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    {linkLabel}
                </Link>
            )}
        </div>
    );
}
