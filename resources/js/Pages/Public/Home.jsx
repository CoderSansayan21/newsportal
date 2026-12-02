import { Head, Link, usePage } from '@inertiajs/react';
import ArticleCard from '@/Components/ArticleCard';
import PublicLayout from '@/Layouts/PublicLayout';
import SectionHeading from '@/Components/SectionHeading';
import VideoCard from '@/Components/VideoCard';

export default function Home({
    breaking = [],
    hero = null,
    featured = [],
    latest = [],
    trending = [],
    popular = [],
    videos = [],
    categoryBlocks = [],
    banners = { top: [], sidebar: [] },
}) {
    const { site } = usePage().props;
    const hasArticles = Boolean(hero);

    return (
        <PublicLayout>
            <Head title="Home" />

            <div className="space-y-10">
                {banners.top?.map((banner) => <Banner key={banner.id} banner={banner} />)}

                <header>
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Today’s news</h1>
                    {site?.tagline && <p className="mt-2 max-w-2xl text-gray-600">{site.tagline}</p>}
                </header>

                {breaking.length > 0 && (
                    <section aria-labelledby="breaking-heading" className="rounded-lg border border-red-100 bg-red-50 p-4">
                        <h2 id="breaking-heading" className="text-sm font-bold uppercase tracking-wide text-red-800">Breaking news</h2>
                        <div className="mt-2 overflow-x-auto" tabIndex="0" aria-label="Breaking news headlines">
                            <ul className="flex min-w-max gap-8">
                                {breaking.map((article) => (
                                    <li key={article.id} className="max-w-xs">
                                        <Link href={route('news.show', article.slug)} className="inline-flex min-h-11 items-center text-sm font-semibold text-red-900 hover:underline focus:outline-none focus:ring-2 focus:ring-red-700">
                                            {article.title}
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </section>
                )}

                {!hasArticles ? (
                    <div className="rounded-lg bg-white p-8 text-center shadow-sm">
                        <h2 className="text-xl font-semibold">No published news yet</h2>
                        <p className="mt-2 text-gray-600">Please check back soon for the latest stories.</p>
                    </div>
                ) : (
                    <>
                        <section aria-labelledby="featured-heading">
                            <SectionHeading id="featured-heading">Featured news</SectionHeading>
                            <div className="grid gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
                                <ArticleCard article={hero} variant="hero" />
                                {featured.length > 0 && (
                                    <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-1">
                                        {featured.map((article) => <ArticleCard key={article.id} article={article} variant="compact" />)}
                                    </div>
                                )}
                            </div>
                        </section>

                        <div className="grid min-w-0 gap-10 lg:grid-cols-[minmax(0,1fr)_18rem]">
                            <main className="min-w-0 space-y-10">
                                {latest.length > 0 && (
                                    <section aria-labelledby="latest-heading">
                                        <SectionHeading id="latest-heading">Latest news</SectionHeading>
                                        <div className="grid gap-5 sm:grid-cols-2">
                                            {latest.map((article) => <ArticleCard key={article.id} article={article} />)}
                                        </div>
                                    </section>
                                )}

                                {videos.length > 0 && (
                                    <section aria-labelledby="videos-heading">
                                        <SectionHeading id="videos-heading" href={route('videos.index')} linkLabel="View all videos">Videos</SectionHeading>
                                        <div className="grid gap-5 sm:grid-cols-2">
                                            {videos.map((video) => <VideoCard key={video.id} video={video} />)}
                                        </div>
                                    </section>
                                )}

                                {categoryBlocks.map((block) => (
                                    <section key={block.category.slug} aria-labelledby={`category-${block.category.slug}`}>
                                        <SectionHeading href={route('category.show', block.category.slug)}>
                                            <span id={`category-${block.category.slug}`}>{block.category.name}</span>
                                        </SectionHeading>
                                        <div className="grid gap-5 sm:grid-cols-2">
                                            {block.articles.map((article) => <ArticleCard key={article.id} article={article} />)}
                                        </div>
                                    </section>
                                ))}
                            </main>

                            <aside className="min-w-0 space-y-8">
                                {banners.sidebar?.map((banner) => <Banner key={banner.id} banner={banner} />)}

                                {trending.length > 0 && (
                                    <section aria-labelledby="trending-heading">
                                        <SectionHeading id="trending-heading">Trending</SectionHeading>
                                        <div className="space-y-3">
                                            {trending.map((article) => <ArticleCard key={article.id} article={article} variant="compact" />)}
                                        </div>
                                    </section>
                                )}

                                {popular.length > 0 && (
                                    <section aria-labelledby="popular-heading">
                                        <SectionHeading id="popular-heading">Popular</SectionHeading>
                                        <div className="space-y-3">
                                            {popular.map((article) => <ArticleCard key={article.id} article={article} variant="compact" />)}
                                        </div>
                                    </section>
                                )}
                            </aside>
                        </div>
                    </>
                )}
            </div>
        </PublicLayout>
    );
}

function Banner({ banner }) {
    const image = banner.image_url ? (
        <img
            src={banner.image_url}
            alt={banner.title || 'Advertisement'}
            className="max-h-64 w-full rounded-lg object-cover"
            width="1200"
            height="250"
            loading="lazy"
            decoding="async"
        />
    ) : (
        <div className="flex min-h-24 items-center justify-center rounded-lg bg-gray-200 px-4 text-center text-sm text-gray-600">
            {banner.title || 'Advertisement'}
        </div>
    );

    return banner.link ? (
        <a href={banner.link} target="_blank" rel={banner.external ? 'noopener noreferrer sponsored' : 'noopener noreferrer'} className="block focus:outline-none focus:ring-2 focus:ring-indigo-500">
            {image}
        </a>
    ) : image;
}
