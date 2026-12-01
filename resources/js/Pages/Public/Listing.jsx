import { Head, Link, usePage } from '@inertiajs/react';
import ArticleCard from '@/Components/ArticleCard';
import CursorPagination from '@/Components/CursorPagination';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Listing({ title, description, seoTitle = title, articles = { items: [], links: {} } }) {
    const { appName } = usePage().props;
    const items = articles.items || [];

    return (
        <PublicLayout>
            <Head title={`${seoTitle} | ${appName}`}>
                <meta name="description" content={description} />
            </Head>

            <div className="space-y-8">
                <header className="space-y-2">
                    <h1 className="break-words text-3xl font-bold tracking-tight sm:text-4xl">{title}</h1>
                    <p className="max-w-2xl text-gray-600">{description}</p>
                </header>

                {items.length > 0 ? (
                    <>
                        <div className="grid min-w-0 grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            {items.map((article) => <ArticleCard key={article.id} article={article} />)}
                        </div>
                        <CursorPagination links={articles.links} />
                    </>
                ) : (
                    <div className="rounded-lg bg-white p-8 text-center shadow-sm">
                        <h2 className="text-xl font-semibold">No published news here yet</h2>
                        <p className="mt-2 text-gray-600">Please check back soon for more stories.</p>
                        <Link href={route('home')} className="mt-5 inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Back to home
                        </Link>
                    </div>
                )}
            </div>
        </PublicLayout>
    );
}
