import { Head, Link, usePage } from '@inertiajs/react';
import Pagination from '@/Components/Pagination';
import PublicLayout from '@/Layouts/PublicLayout';
import VideoCard from '@/Components/VideoCard';

export default function Videos({ videos }) {
    const { site } = usePage().props;
    const items = videos?.data || [];

    return (
        <PublicLayout>
            <Head title={`Videos | ${site?.name || ''}`} />
            <div className="space-y-8">
                <header className="space-y-2"><h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Videos</h1><p className="max-w-2xl text-gray-600">Watch the latest videos from the site.</p></header>
                {items.length ? <><div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">{items.map((video) => <VideoCard key={video.id} video={video} />)}</div><Pagination links={videos.links} /></> : <EmptyState />}
            </div>
        </PublicLayout>
    );
}

function EmptyState() {
    return <div className="rounded-lg bg-white p-8 text-center shadow-sm"><h2 className="text-xl font-semibold">No videos yet</h2><p className="mt-2 text-gray-600">Please check back soon for new videos.</p><Link href={route('home')} className="mt-5 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Back to home</Link></div>;
}
