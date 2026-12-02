import { Head, Link, usePage } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Categories({ categories = [] }) {
    const { site } = usePage().props;

    return (
        <PublicLayout>
            <Head title={`Categories | ${site?.name || ''}`} />
            <div className="space-y-8">
                <header className="space-y-2">
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Categories</h1>
                    <p className="max-w-2xl text-gray-600">Explore news by topic.</p>
                </header>

                {categories.length > 0 ? (
                    <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {categories.map((category) => (
                            <Link key={category.id} href={route('category.show', category.slug)} className="rounded-lg bg-white p-5 shadow-sm transition hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <h2 className="text-xl font-semibold text-indigo-700">{category.name}</h2>
                                {category.description && <p className="mt-2 text-gray-600">{category.description}</p>}
                                <p className="mt-4 text-sm text-gray-500">{category.published_articles_count} published {category.published_articles_count === 1 ? 'article' : 'articles'}</p>
                            </Link>
                        ))}
                    </div>
                ) : (
                    <div className="rounded-lg bg-white p-8 text-center shadow-sm">
                        <h2 className="text-xl font-semibold">No categories yet</h2>
                        <p className="mt-2 text-gray-600">Please check back soon for news categories.</p>
                    </div>
                )}
            </div>
        </PublicLayout>
    );
}
