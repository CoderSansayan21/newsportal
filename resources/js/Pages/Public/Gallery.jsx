import { Head, Link, usePage } from '@inertiajs/react';
import GalleryGrid from '@/Components/GalleryGrid';
import Pagination from '@/Components/Pagination';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Gallery({ items }) {
    const { site } = usePage().props;
    const galleryItems = items?.data || [];

    return (
        <PublicLayout>
            <Head title={`Gallery | ${site?.name || ''}`} />
            <div className="space-y-8">
                <header className="space-y-2"><h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Gallery</h1><p className="max-w-2xl text-gray-600">Browse the latest photos from the site.</p></header>
                {galleryItems.length ? <><GalleryGrid items={galleryItems} /><Pagination links={items.links} /></> : <EmptyState />}
            </div>
        </PublicLayout>
    );
}

function EmptyState() {
    return <div className="rounded-lg bg-white p-8 text-center shadow-sm"><h2 className="text-xl font-semibold">No gallery photos yet</h2><p className="mt-2 text-gray-600">Please check back soon for new photos.</p><Link href={route('home')} className="mt-5 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Back to home</Link></div>;
}
