import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import ArticleCard from '@/Components/ArticleCard';
import ArticleGallery from '@/Components/ArticleGallery';
import AuthorBox from '@/Components/AuthorBox';
import Markdown from '@/Components/Markdown';
import PublicLayout from '@/Layouts/PublicLayout';
import VideoEmbed from '@/Components/VideoEmbed';
import Recaptcha from '@/Components/Recaptcha';

function formatPublishedAt(value) {
    if (!value) return '';
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value));
}

export default function Article({ article, related = [], comments = [], comment_count = 0, isFavourited = false, meta_description, site_name }) {
    const { auth, flash = {} } = usePage().props;
    const [copied, setCopied] = useState(false);
    const [recaptchaReset, setRecaptchaReset] = useState(0);
    const commentForm = useForm({ body: '', recaptcha_token: '' });
    const shareUrl = route('news.show', article.slug);

    const submitComment = (e) => {
        e.preventDefault();
        commentForm.post(route('news.comments.store', article.slug), { preserveScroll: true, onSuccess: () => commentForm.reset(), onFinish: () => { commentForm.reset('recaptcha_token'); setRecaptchaReset((value) => value + 1); } });
    };

    const copyLink = async () => {
        try {
            await navigator.clipboard.writeText(shareUrl);
        } catch {
            const input = document.createElement('input');
            input.value = shareUrl;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
        }
        setCopied(true);
        window.setTimeout(() => setCopied(false), 2000);
    };

    const encodedUrl = encodeURIComponent(shareUrl);
    const encodedTitle = encodeURIComponent(article.title);

    return (
        <PublicLayout>
            <Head title={article.title + ' | ' + site_name} />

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

                    {article.image_url ? <img src={article.image_url} alt={article.title} className="aspect-[16/9] w-full rounded-lg object-cover" width="1200" height="675" fetchPriority="high" decoding="async" /> : <div className="flex aspect-[16/9] w-full items-center justify-center rounded-lg bg-gray-200 text-sm text-gray-500">No image available</div>}

                    {article.tags.length > 0 && <div className="flex flex-wrap gap-2" aria-label="Tags">{article.tags.map((tag) => <span key={tag.id} className="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">{tag.name}</span>)}</div>}

                    <Markdown className="break-words overflow-wrap-anywhere text-lg" >{article.body}</Markdown>
                    <AuthorBox author={article.author} />
                    <ArticleGallery images={article.gallery} />
                    <VideoEmbed videos={article.videos} />

                    <div className="flex flex-wrap items-center gap-2 border-y py-4" aria-label="Share this article">
                        <span className="mr-2 text-sm font-semibold">Share</span>
                        <a href={`https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`} target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook" className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">Facebook</a>
                        <a href={`https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`} target="_blank" rel="noopener noreferrer" aria-label="Share on X" className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">X</a>
                        <a href={`https://wa.me/?text=${encodedTitle}%20${encodedUrl}`} target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">WhatsApp</a>
                        <button type="button" onClick={copyLink} className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{copied ? 'Copied' : 'Copy link'}</button>
                    </div>

                    <div className="space-y-4" aria-labelledby="comments-heading">
                        <div className="flex items-center justify-between gap-4"><h2 id="comments-heading" className="text-2xl font-bold">Comments <span className="text-base font-normal text-gray-500">({comment_count})</span></h2><form method="post" onSubmit={(e) => { e.preventDefault(); router.post(route('news.favourite', article.slug)); }}><button type="submit" className="inline-flex min-h-11 items-center gap-2 rounded-md border px-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500" aria-label={isFavourited ? 'Remove from favourites' : 'Add to favourites'}>{isFavourited ? '♥ Saved' : '♡ Save'}</button></form></div>
                        {flash.success && <p className="rounded-md bg-green-50 px-3 py-2 text-sm text-green-700">{flash.success}</p>}
                        {comments.length > 0 ? <div className="space-y-4">{comments.map((comment) => <article key={comment.id} className="rounded-lg bg-white p-4 shadow-sm"><div className="flex flex-wrap items-baseline gap-2"><strong>{comment.author}</strong><time className="text-sm text-gray-500" dateTime={comment.created_at}>{relativeTime(comment.created_at)}</time></div><p className="mt-2 whitespace-pre-wrap break-words text-gray-700">{comment.body}</p></article>)}</div> : <p className="text-gray-600">No comments yet. Be the first to join the discussion.</p>}
                        {auth?.user ? <form onSubmit={submitComment} className="space-y-3"><label htmlFor="comment-body" className="font-semibold">Leave a comment</label><textarea id="comment-body" value={commentForm.data.body} onChange={(e) => commentForm.setData('body', e.target.value)} rows="4" maxLength="1000" className="block w-full rounded-md border-gray-300" placeholder="Share your thoughts" required /><p className="text-sm text-gray-500">{commentForm.data.body.length}/1000</p>{commentForm.errors.body && <p className="text-sm text-red-600">{commentForm.errors.body}</p>}<Recaptcha onToken={(token) => commentForm.setData('recaptcha_token', token)} resetSignal={recaptchaReset} /><button type="submit" disabled={commentForm.processing} className="inline-flex min-h-11 rounded-md bg-indigo-700 px-4 py-2 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Post comment</button></form> : <p><Link href={route('login')} className="font-semibold text-indigo-700 underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Log in to comment</Link></p>}
                    </div>
                </article>

                {related.length > 0 && <aside className="min-w-0 space-y-4" aria-labelledby="related-heading"><h2 id="related-heading" className="text-2xl font-bold">Related news</h2><div className="space-y-4">{related.map((item) => <ArticleCard key={item.id} article={item} variant="compact" />)}</div></aside>}
            </div>
        </PublicLayout>
    );
}

function relativeTime(value) {
    if (!value) return '';
    const seconds = Math.round((new Date(value).getTime() - Date.now()) / 1000);
    const formatter = new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' });
    const units = [['year', 31536000], ['month', 2592000], ['week', 604800], ['day', 86400], ['hour', 3600], ['minute', 60]];
    const unit = units.find(([, size]) => Math.abs(seconds) >= size) || ['second', 1];
    return formatter.format(Math.round(seconds / unit[1]), unit[0]);
}
