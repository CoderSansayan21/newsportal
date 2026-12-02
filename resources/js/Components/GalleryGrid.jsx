import { useEffect, useRef, useState } from 'react';
import { Link } from '@inertiajs/react';

export default function GalleryGrid({ items = [], heading = null, headingId = 'gallery-heading' }) {
    const [activeIndex, setActiveIndex] = useState(null);
    const triggerRef = useRef(null);
    const dialogRef = useRef(null);
    const activeItem = activeIndex === null ? null : items[activeIndex];

    useEffect(() => {
        if (activeIndex === null) {
            triggerRef.current?.focus();
            return undefined;
        }

        const onKeyDown = (event) => {
            if (event.key === 'Escape') setActiveIndex(null);
            if (event.key === 'ArrowLeft') setActiveIndex((index) => (index - 1 + items.length) % items.length);
            if (event.key === 'ArrowRight') setActiveIndex((index) => (index + 1) % items.length);
            if (event.key !== 'Tab') return;

            const focusable = dialogRef.current?.querySelectorAll('button, a[href]');
            if (!focusable?.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        };

        document.addEventListener('keydown', onKeyDown);
        dialogRef.current?.querySelector('button')?.focus();
        return () => document.removeEventListener('keydown', onKeyDown);
    }, [activeIndex, items.length]);

    if (!items.length) return null;

    return (
        <section aria-labelledby={heading ? headingId : undefined} className="space-y-4">
            {heading && <h2 id={headingId} className="text-2xl font-bold">{heading}</h2>}
            <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                {items.map((item, index) => (
                    <article key={item.id} className="overflow-hidden rounded-lg bg-white shadow-sm">
                        <button
                            type="button"
                            ref={index === activeIndex ? triggerRef : undefined}
                            className="group block w-full text-left focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
                            onClick={(event) => { triggerRef.current = event.currentTarget; setActiveIndex(index); }}
                            aria-label={`Open ${item.caption || item.title || 'gallery image'}`}
                        >
                            <img src={item.thumb_url || item.image_url} alt={item.caption || item.title || 'Gallery image'} className="aspect-[4/3] w-full object-cover transition group-hover:scale-105" width="640" height="480" loading="lazy" decoding="async" />
                        </button>
                        <div className="space-y-1 p-3">
                            {(item.caption || item.title) && <p className="text-sm text-gray-700">{item.caption || item.title}</p>}
                            {item.article && <Link href={route('news.show', item.article.slug)} className="inline-flex min-h-11 items-center text-sm font-semibold text-indigo-700 underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Read the story</Link>}
                        </div>
                    </article>
                ))}
            </div>

            {activeItem && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" role="presentation" onMouseDown={(event) => { if (event.target === event.currentTarget) setActiveIndex(null); }}>
                    <div ref={dialogRef} role="dialog" aria-modal="true" aria-label={activeItem.caption || activeItem.title || 'Gallery image'} className="relative max-h-full max-w-5xl rounded-lg bg-white p-3">
                        <button type="button" onClick={() => setActiveIndex(null)} className="absolute right-2 top-2 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/70 text-2xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-400" aria-label="Close image">×</button>
                        <img src={activeItem.image_url} alt={activeItem.caption || activeItem.title || 'Gallery image'} className="max-h-[75vh] max-w-full object-contain" width="1200" height="900" decoding="async" />
                        <div className="flex flex-wrap items-center justify-between gap-2 px-1 pt-2">
                            <p className="text-sm text-gray-700">{activeItem.caption || activeItem.title}</p>
                            {activeItem.article && <Link href={route('news.show', activeItem.article.slug)} className="text-sm font-semibold text-indigo-700 underline focus:outline-none focus:ring-2 focus:ring-indigo-500">Read the story</Link>}
                        </div>
                        <div className="mt-2 flex justify-between gap-2">
                            <button type="button" onClick={() => setActiveIndex((index) => (index - 1 + items.length) % items.length)} className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500" aria-label="Previous image">Previous</button>
                            <button type="button" onClick={() => setActiveIndex((index) => (index + 1) % items.length)} className="inline-flex min-h-11 items-center rounded-md border px-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500" aria-label="Next image">Next</button>
                        </div>
                    </div>
                </div>
            )}
        </section>
    );
}
