import { Head, Link } from '@inertiajs/react';

export default function TooManyRequests() {
    return <div className="flex min-h-screen items-center justify-center bg-gray-50 px-6 text-center"><Head title="Please try again later" /><main><h1 className="text-4xl font-bold">Please try again later</h1><p className="mt-3 text-gray-600">Too many requests were received. Wait a moment and try again.</p><Link href={route('home')} className="mt-6 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white">Back to home</Link></main></div>;
}
