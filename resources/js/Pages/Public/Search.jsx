import { Head, Link, usePage } from '@inertiajs/react';
import ArticleCard from '@/Components/ArticleCard';
import CursorPagination from '@/Components/CursorPagination';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Search({ term = '', searched = false, articles = { items: [], links: {} }, resultCount = null }) {
    const { appName } = usePage().props;
    const items = articles.items || [];
    const title = searched ? `Search results for "${term}"` : 'Search';

    return (
        <PublicLayout>
            <Head title={`${title} | ${appName}`}>
                <meta name="description" content="Search published news from Ellsiax News." />
                <meta name="robots" content="noindex" />
            </Head>

            <div className="space-y-8">
                <header className="space-y-2">
                    <h1 className="break-words text-3xl font-bold tracking-tight sm:text-4xl">{title}</h1>
                    {searched && resultCount !== null && <p className="text-gray-600">{resultCount} result{resultCount === 1 ? '' : 's'}</p>}
                </header>

                {!searched ? (
                    <EmptySearch message="Type something to search" />
                ) : items.length === 0 ? (
                    <EmptySearch message={`No articles found for "${term}"`} />
                ) : (
                    <>
                        <div className="grid min-w-0 grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            {items.map((article) => <ArticleCard key={article.id} article={article} />)}
                        </div>
                        <CursorPagination links={articles.links} />
                    </>
                )}
            </div>
        </PublicLayout>
    );
}

function EmptySearch({ message }) {
    return (
        <div className="rounded-lg bg-white p-8 text-center shadow-sm">
            <h2 className="text-xl font-semibold">{message}</h2>
            <p className="mt-2 text-gray-600">Try another phrase or browse the latest published news.</p>
            <Link href={route('latest')} className="mt-5 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                Browse latest news
            </Link>
        </div>
    );
}
