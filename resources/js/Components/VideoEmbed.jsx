import VideoCard from '@/Components/VideoCard';

export default function VideoEmbed({ videos = [] }) {
    if (!videos.length) return null;

    return (
        <section aria-labelledby="video-heading" className="space-y-4">
            <h2 id="video-heading" className="text-2xl font-bold">Video</h2>
            <div className="grid gap-6 md:grid-cols-2">
                {videos.map((video) => <VideoCard key={video.id} video={video} />)}
            </div>
        </section>
    );
}
