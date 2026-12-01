import { Link } from '@inertiajs/react';

function formatDate(value) {
    if (!value) return '';

    return new Intl.DateTimeFormat(undefined, {
        dateStyle: 'medium',
    }).format(new Date(value));
}

export default function ArticleCard({ article, variant = 'default' }) {
    const imageUrl = variant === 'hero'
        ? article.image_url || article.thumb_url
        : article.thumb_url || article.image_url;

    if (variant === 'hero') {
        return (
            <article className="overflow-hidden rounded-lg bg-white shadow-sm">
                {imageUrl ? (
                    <img
                        src={imageUrl}
                        alt={article.title}
                        className="aspect-[16/9] w-full object-cover"
                        width="1200"
                        height="675"
                        fetchPriority="high"
                        decoding="async"
                    />
                ) : (
                    <div className="flex aspect-[16/9] w-full items-center justify-center bg-gray-200 text-sm text-gray-500">
                        No image available
                    </div>
                )}
                <div className="space-y-3 p-5">
                    <CategoryLink article={article} />
                    <h2 className="text-2xl font-bold leading-tight sm:text-3xl">
                        <Link href={route('news.show', article.slug)} className="focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            {article.title}
                        </Link>
                    </h2>
                    {article.excerpt && <p className="text-gray-600">{article.excerpt}</p>}
                    <ArticleMeta article={article} />
                </div>
            </article>
        );
    }

    if (variant === 'compact') {
        return (
            <article className="flex gap-3 rounded-lg bg-white p-3 shadow-sm">
                <CardImage article={article} imageUrl={imageUrl} compact />
                <div className="min-w-0 space-y-1">
                    <CategoryLink article={article} />
                    <h3 className="line-clamp-3 font-semibold leading-snug">
                        <Link href={route('news.show', article.slug)} className="focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            {article.title}
                        </Link>
                    </h3>
                    <ArticleMeta article={article} />
                </div>
            </article>
        );
    }

    return (
        <article className="overflow-hidden rounded-lg bg-white shadow-sm">
            <CardImage article={article} imageUrl={imageUrl} />
            <div className="space-y-2 p-4">
                <CategoryLink article={article} />
                <h3 className="text-lg font-semibold leading-snug">
                    <Link href={route('news.show', article.slug)} className="focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        {article.title}
                    </Link>
                </h3>
                {article.excerpt && <p className="line-clamp-2 text-sm text-gray-600">{article.excerpt}</p>}
                <ArticleMeta article={article} />
            </div>
        </article>
    );
}

function CardImage({ article, imageUrl, compact = false }) {
    return imageUrl ? (
        <img
            src={imageUrl}
            alt={article.title}
            className={compact ? 'h-20 w-28 shrink-0 rounded object-cover' : 'aspect-[16/9] w-full object-cover'}
            width={compact ? 112 : 640}
            height={compact ? 80 : 360}
            loading="lazy"
            decoding="async"
        />
    ) : (
        <div className={compact ? 'flex h-20 w-28 shrink-0 items-center justify-center rounded bg-gray-200 text-center text-xs text-gray-500' : 'flex aspect-[16/9] w-full items-center justify-center bg-gray-200 text-sm text-gray-500'}>
            No image available
        </div>
    );
}

function CategoryLink({ article }) {
    if (!article.category) return null;

    return (
        <Link
            href={route('category.show', article.category.slug)}
            className="inline-flex min-h-11 items-center text-xs font-semibold uppercase tracking-wide text-indigo-700 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
            {article.category.name}
        </Link>
    );
}

function ArticleMeta({ article }) {
    return (
        <p className="text-xs text-gray-500">
            {article.author} · {formatDate(article.published_at)}
        </p>
    );
}
