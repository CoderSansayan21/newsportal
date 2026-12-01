import { useEffect, useRef, useState } from 'react';

export default function ArticleGallery({ images = [] }) {
    const [activeIndex, setActiveIndex] = useState(null);
    const triggerRef = useRef(null);
    const dialogRef = useRef(null);

    useEffect(() => {
        if (activeIndex === null) {
            triggerRef.current?.focus();
            return undefined;
        }

        const onKeyDown = (event) => {
            if (event.key === 'Escape') {
                setActiveIndex(null);
                return;
            }
            if (event.key !== 'Tab') return;

            const focusable = dialogRef.current?.querySelectorAll('button');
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
    }, [activeIndex]);

    if (!images.length) return null;

    const activeImage = activeIndex === null ? null : images[activeIndex];

    return (
        <section aria-labelledby="gallery-heading" className="space-y-4">
            <h2 id="gallery-heading" className="text-2xl font-bold">In this story</h2>
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                {images.map((image, index) => (
                    <button
                        key={image.id}
                        type="button"
                        ref={index === activeIndex ? triggerRef : undefined}
                        className="group overflow-hidden rounded-lg border text-left focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        onClick={(event) => { triggerRef.current = event.currentTarget; setActiveIndex(index); }}
                        aria-label={`Open ${image.caption || image.title || 'gallery image'}`}
                    >
                        <img src={image.image_url} alt={image.caption || image.title || 'Article gallery'} className="aspect-[4/3] w-full object-cover transition group-hover:scale-105" width="640" height="480" loading="lazy" decoding="async" />
                        {(image.caption || image.title) && <span className="block p-2 text-xs text-gray-600">{image.caption || image.title}</span>}
                    </button>
                ))}
            </div>

            {activeImage && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" role="presentation" onMouseDown={(event) => { if (event.target === event.currentTarget) setActiveIndex(null); }}>
                    <div ref={dialogRef} role="dialog" aria-modal="true" aria-label={activeImage.caption || activeImage.title || 'Gallery image'} className="relative max-h-full max-w-5xl rounded-lg bg-white p-3">
                        <button type="button" onClick={() => setActiveIndex(null)} className="absolute right-2 top-2 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/70 text-2xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-400" aria-label="Close image">×</button>
                        <img src={activeImage.image_url} alt={activeImage.caption || activeImage.title || 'Article gallery'} className="max-h-[80vh] max-w-full object-contain" width="1200" height="900" decoding="async" />
                        {(activeImage.caption || activeImage.title) && <p className="px-1 pt-2 text-sm text-gray-700">{activeImage.caption || activeImage.title}</p>}
                    </div>
                </div>
            )}
        </section>
    );
}
