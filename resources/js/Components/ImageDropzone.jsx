import { useEffect, useRef, useState } from 'react';

const types = ['image/jpeg', 'image/png', 'image/webp'];

export default function ImageDropzone({ id = 'image', value, onChange, currentUrl, onRemoveCurrent, error, maxSize = 5 * 1024 * 1024 }) {
    const input = useRef(null);
    const [preview, setPreview] = useState(null);
    const [message, setMessage] = useState('');
    const [dragging, setDragging] = useState(false);
    useEffect(() => () => preview && URL.revokeObjectURL(preview), [preview]);
    const choose = (file) => {
        if (!file) return;
        if (!types.includes(file.type)) return setMessage('Choose a JPG, PNG, or WebP image.');
        if (file.size > maxSize) return setMessage(`Image must be smaller than ${Math.round(maxSize / 1024 / 1024)} MB.`);
        setMessage(''); setPreview(URL.createObjectURL(file)); onChange(file);
    };
    const remove = () => { setPreview(null); onChange(null); onRemoveCurrent?.(); setMessage('Image removed.'); };
    return <div>
        <div className={`rounded-md border-2 border-dashed p-4 text-center ${dragging ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300'}`} onDragOver={(e) => { e.preventDefault(); setDragging(true); }} onDragLeave={() => setDragging(false)} onDrop={(e) => { e.preventDefault(); setDragging(false); choose(e.dataTransfer.files[0]); }}>
            <input ref={input} id={id} type="file" accept="image/jpeg,image/png,image/webp" className="sr-only" onChange={(e) => choose(e.target.files[0])} />
            {(preview || currentUrl) && <img src={preview || currentUrl} alt="Selected preview" className="mx-auto mb-3 max-h-40 rounded object-contain" decoding="async" />}
            <button type="button" className="min-h-11 rounded border px-4 py-2 text-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500" onClick={() => input.current?.click()}>{preview || currentUrl ? 'Replace image' : 'Choose image'}</button>
            {(preview || currentUrl) && <button type="button" className="ml-2 min-h-11 px-3 text-sm text-red-600 hover:underline" onClick={remove}>Remove</button>}
            <p className="mt-2 text-xs text-gray-500">Drag and drop or choose JPG, PNG, WebP (max 5 MB).</p>
        </div>
        <p aria-live="polite" className="mt-1 text-sm text-red-600">{message || error}</p>
    </div>;
}
