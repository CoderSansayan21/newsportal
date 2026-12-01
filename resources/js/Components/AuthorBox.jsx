export default function AuthorBox({ author }) {
    if (!author) return null;

    const initials = author.name
        .split(/\s+/)
        .map((part) => part[0])
        .join('')
        .slice(0, 2)
        .toUpperCase();

    return (
        <section className="flex gap-4 rounded-lg border bg-white p-4" aria-labelledby="author-heading">
            {author.photo_url ? (
                <img src={author.photo_url} alt={author.name} className="h-16 w-16 shrink-0 rounded-full object-cover" width="64" height="64" loading="lazy" decoding="async" />
            ) : (
                <div className="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" aria-hidden="true">{initials}</div>
            )}
            <div className="min-w-0">
                <h2 id="author-heading" className="font-semibold">{author.name}</h2>
                {author.bio && <p className="mt-1 break-words text-sm text-gray-600">{author.bio}</p>}
            </div>
        </section>
    );
}
