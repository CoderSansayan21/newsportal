import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    const { appName } = usePage().props;

    return (
        <div className="flex min-h-screen flex-col items-center bg-gray-50 px-4 py-6 sm:justify-center sm:py-10">
            <div className="flex flex-col items-center gap-3">
                <Link href="/" className="flex items-center gap-3 rounded-md text-xl font-bold text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <ApplicationLogo className="h-12 w-12 fill-current text-indigo-700" />
                    <span>{appName}</span>
                </Link>
            </div>

            <div className="mt-6 w-full max-w-md overflow-hidden rounded-lg bg-white px-5 py-6 shadow-md sm:px-8">
                {children}
            </div>
        </div>
    );
}
