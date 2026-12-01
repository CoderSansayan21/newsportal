import { Head, Link } from '@inertiajs/react';
import ArticleCard from '@/Components/ArticleCard';
import ArticleGallery from '@/Components/ArticleGallery';
import AuthorBox from '@/Components/AuthorBox';
import Markdown from '@/Components/Markdown';
import PublicLayout from '@/Layouts/PublicLayout';
import VideoEmbed from '@/Components/VideoEmbed';

function formatPublishedAt(value) {
    if (!value) return '';
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value));
}

export default function Article({ article, related = [], meta_description, site_name }) {
    return (
        <PublicLayout>
            <Head title={`${article.title} | ${site_name}`}>
                <meta name="description" content={meta_description} />
            </Head>

            <div className="grid min-w-0 gap-10 lg:grid-cols-[minmax(0,1fr)_18rem]">
                <article className="min-w-0 max-w-[75ch] space-y-8">
                    <header className="space-y-4">
                        {article.category && <Link href={route('category.show', article.category.slug)} className="inline-flex min-h-11 items-center text-sm font-semibold uppercase tracking-wide text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">{article.category.name}</Link>}
                        <h1 className="break-words text-3xl font-bold leading-tight tracking-tight sm:text-4xl">{article.title}</h1>
                        {article.excerpt && <p className="break-words text-xl leading-relaxed text-gray-600">{article.excerpt}</p>}
                        <div className="flex flex-wrap gap-x-3 gap-y-1 text-sm text-gray-500">
                            <time dateTime={article.published_at}>{formatPublishedAt(article.published_at)}</time>
                            <span aria-hidden="true">·</span>
                            <span>{article.reading_time} min read</span>
                        </div>
                    </header>

                    {article.image_url ? <img src={article.image_url} alt={article.title} className="aspect-[16/9] w-full rounded-lg object-cover" width="1200" height="675" /> : <div className="flex aspect-[16/9] w-full items-center justify-center rounded-lg bg-gray-200 text-sm text-gray-500">No image available</div>}

                    {article.tags.length > 0 && <div className="flex flex-wrap gap-2" aria-label="Tags">{article.tags.map((tag) => <span key={tag.id} className="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">{tag.name}</span>)}</div>}

                    <Markdown className="break-words overflow-wrap-anywhere text-lg" >{article.body}</Markdown>
                    <AuthorBox author={article.author} />
                    <ArticleGallery images={article.gallery} />
                    <VideoEmbed videos={article.videos} />
                </article>

                {related.length > 0 && <aside className="min-w-0 space-y-4" aria-labelledby="related-heading"><h2 id="related-heading" className="text-2xl font-bold">Related news</h2><div className="space-y-4">{related.map((item) => <ArticleCard key={item.id} article={item} variant="compact" />)}</div></aside>}
            </div>
        </PublicLayout>
    );
}
