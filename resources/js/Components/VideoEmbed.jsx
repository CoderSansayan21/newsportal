export default function VideoEmbed({ videos = [] }) {
    if (!videos.length) return null;

    return (
        <section aria-labelledby="video-heading" className="space-y-4">
            <h2 id="video-heading" className="text-2xl font-bold">Video</h2>
            <div className="grid gap-6 md:grid-cols-2">
                {videos.map((video) => (
                    <figure key={video.id} className="space-y-2">
                        <div className="aspect-video overflow-hidden rounded-lg bg-black">
                            <iframe src={`https://www.youtube-nocookie.com/embed/${encodeURIComponent(video.youtube_id)}`} title={video.title} loading="lazy" className="h-full w-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowFullScreen />
                        </div>
                        <figcaption className="text-sm font-medium text-gray-700">{video.title}</figcaption>
                    </figure>
                ))}
            </div>
        </section>
    );
}
