import { useState } from 'react';
import { Link } from '@inertiajs/react';

export default function VideoCard({ video }) {
    const [playing, setPlaying] = useState(false);
    const thumbnail = `https://i.ytimg.com/vi/${encodeURIComponent(video.youtube_id)}/hqdefault.jpg`;

    return (
        <article className="overflow-hidden rounded-lg bg-white shadow-sm">
            <div className="aspect-video overflow-hidden bg-black">
                {playing ? (
                    <iframe
                        src={`https://www.youtube-nocookie.com/embed/${encodeURIComponent(video.youtube_id)}?autoplay=1`}
                        title={video.title}
                        className="h-full w-full border-0"
                        allow="autoplay; encrypted-media; picture-in-picture"
                        allowFullScreen
                    />
                ) : (
                    <button
                        type="button"
                        className="group relative h-full w-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-400"
                        onClick={() => setPlaying(true)}
                        aria-label={`Play video: ${video.title}`}
                    >
                        <img src={thumbnail} alt={video.title} className="h-full w-full object-cover" width="640" height="360" loading="lazy" decoding="async" />
                        <span className="absolute inset-0 flex items-center justify-center bg-black/25 text-4xl text-white transition group-hover:bg-black/40" aria-hidden="true">▶</span>
                    </button>
                )}
            </div>
            <div className="space-y-2 p-4">
                <h2 className="font-semibold leading-snug">{video.title}</h2>
                {video.article && <Link href={route('news.show', video.article.slug)} className="inline-flex min-h-11 items-center text-sm font-semibold text-indigo-700 underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Read the story</Link>}
            </div>
        </article>
    );
}
