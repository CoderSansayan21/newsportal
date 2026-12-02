import { Link, usePage } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    const { site } = usePage().props;

    return (
        <div className="flex min-h-screen flex-col items-center bg-gray-50 px-4 py-6 sm:justify-center sm:py-10">
            <div className="flex flex-col items-center gap-3">
                <Link href="/" className="rounded-md text-xl font-bold text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {site?.name}
                </Link>
            </div>

            <div className="mt-6 w-full max-w-md overflow-hidden rounded-lg bg-white px-5 py-6 shadow-md sm:px-8">
                {children}
            </div>
        </div>
    );
}
