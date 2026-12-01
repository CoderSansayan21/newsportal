import ArticleCard from '@/Components/ArticleCard';
import Pagination from '@/Components/Pagination';
import PublicLayout from '@/Layouts/PublicLayout';
import { Head, Link } from '@inertiajs/react';

export default function Favourites({ articles }) {
    return (
        <PublicLayout>
            <Head title="My favourites" />
            <div className="space-y-6">
                <div>
                    <h1 className="text-3xl font-bold tracking-tight">My favourites</h1>
                    <p className="mt-2 text-gray-600">Stories you saved for later.</p>
                </div>
                {articles.data.length > 0 ? (
                    <>
                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            {articles.data.map((article) => <ArticleCard key={article.id} article={article} />)}
                        </div>
                        <Pagination links={articles.links} />
                    </>
                ) : (
                    <div className="rounded-lg bg-white p-8 text-center shadow-sm">
                        <p className="text-gray-600">You have not saved any stories yet.</p>
                        <Link href={route('latest')} className="mt-4 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 py-2 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Browse latest news</Link>
                    </div>
                )}
            </div>
        </PublicLayout>
    );
}
