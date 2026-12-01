import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import ImageDropzone from '@/Components/ImageDropzone';

const fieldClass = 'mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm';
const fieldNames = [
    'title',
    'excerpt',
    'body',
    'category_id',
    'author_id',
    'status',
    'published_at',
    'tag_ids',
    'is_featured',
    'is_breaking',
    'on_homepage',
    'image',
];

export default function ArticleForm({ article = null, categories, authors, tags }) {
    const isEdit = Boolean(article);
    const [serverError, setServerError] = useState('');
    const [categoryOptions, setCategoryOptions] = useState(categories);
    const [authorOptions, setAuthorOptions] = useState(authors);
    const [tagOptions, setTagOptions] = useState(tags);
    const [tagSearch, setTagSearch] = useState('');
    const [quick, setQuick] = useState(null);

    const { data, setData, post, transform, processing, errors } = useForm({
        title: article?.title ?? '',
        excerpt: article?.excerpt ?? '',
        body: article?.body ?? '',
        category_id: article?.category_id ?? '',
        author_id: article?.author_id ?? '',
        status: article?.status ?? 'draft',
        published_at: article?.published_at ?? '',
        is_featured: article?.is_featured ?? false,
        is_breaking: article?.is_breaking ?? false,
        on_homepage: article?.on_homepage ?? true,
        tag_ids: article?.tag_ids ?? [],
        image: null,
        remove_image: false,
    });

    const toggleTag = (id) =>
        setData('tag_ids', data.tag_ids.includes(id) ? data.tag_ids.filter((t) => t !== id) : [...data.tag_ids, id]);

    const submit = (e) => {
        e.preventDefault();
        setServerError('');
        // File upload + PUT: multipart ku POST + _method spoof venum
        transform((d) => (isEdit ? { ...d, _method: 'put' } : d));
        post(isEdit ? route('admin.articles.update', article.id) : route('admin.articles.store'), {
            forceFormData: true,
            onError: (formErrors) => {
                const hasServerError = formErrors.server
                    || formErrors.message
                    || Object.keys(formErrors).some((key) => !fieldNames.includes(key));

                if (hasServerError) {
                    setServerError('The article could not be saved. Please try again.');
                }
            },
        });
    };

    const errorEntries = Object.entries(errors).filter(([key]) => fieldNames.includes(key));

    return (
        <form onSubmit={submit} className="max-w-3xl space-y-5 rounded-lg bg-white p-4 shadow-sm md:p-6">
            {serverError && (
                <div role="alert" className="rounded-md bg-red-50 p-4 text-sm text-red-700">
                    {serverError}
                </div>
            )}

            {errorEntries.length > 0 && (
                <div role="alert" className="rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <p className="font-semibold">Please correct the following errors:</p>
                    <ul className="mt-2 list-disc space-y-1 pl-5">
                        {errorEntries.map(([field, message]) => (
                            <li key={field}>{message}</li>
                        ))}
                    </ul>
                </div>
            )}

            <div>
                <InputLabel htmlFor="title" value="Title" />
                <TextInput id="title" className="mt-1 block w-full" value={data.title} onChange={(e) => setData('title', e.target.value)} />
                <InputError message={errors.title} className="mt-1" />
            </div>

            <div>
                <InputLabel htmlFor="excerpt" value="Short summary" />
                <textarea id="excerpt" rows="2" className={fieldClass} value={data.excerpt} onChange={(e) => setData('excerpt', e.target.value)} />
                <InputError message={errors.excerpt} className="mt-1" />
            </div>

            <div>
                <InputLabel htmlFor="body" value="Body (Markdown)" />
                <textarea id="body" rows="12" className={`${fieldClass} font-mono`} value={data.body} onChange={(e) => setData('body', e.target.value)} />
                <p className="mt-1 text-xs text-gray-500">Use ## for headings, **bold**, - for lists, [text](url) for links.</p>
                <InputError message={errors.body} className="mt-1" />
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
                <div>
                    <InputLabel htmlFor="category_id" value="Category" />
                    <div className="flex gap-2"><select id="category_id" className={fieldClass} value={data.category_id} onChange={(e) => setData('category_id', e.target.value)}>
                        <option value="">Select category</option>
                        {categoryOptions.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select><button type="button" className="min-h-11 whitespace-nowrap rounded border px-2 text-xs" onClick={() => setQuick('category')}>+ New</button></div>
                    <InputError message={errors.category_id} className="mt-1" />
                </div>
                <div>
                    <InputLabel htmlFor="author_id" value="Author" />
                    <div className="flex gap-2"><select id="author_id" className={fieldClass} value={data.author_id} onChange={(e) => setData('author_id', e.target.value)}>
                        <option value="">Select author</option>
                        {authorOptions.map((a) => <option key={a.id} value={a.id}>{a.name}</option>)}
                    </select><button type="button" className="min-h-11 whitespace-nowrap rounded border px-2 text-xs" onClick={() => setQuick('author')}>+ New</button></div>
                    <InputError message={errors.author_id} className="mt-1" />
                </div>
                <div>
                    <InputLabel htmlFor="status" value="Status" />
                    <select id="status" className={fieldClass} value={data.status} onChange={(e) => setData('status', e.target.value)}>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    <InputError message={errors.status} className="mt-1" />
                </div>
                <div>
                    <InputLabel htmlFor="published_at" value="Publish date and time" />
                    <input id="published_at" type="datetime-local" className={fieldClass} value={data.published_at} onChange={(e) => setData('published_at', e.target.value)} />
                    <p className="mt-1 text-xs text-gray-500">Empty = publish now. Future date = scheduled.</p>
                    <InputError message={errors.published_at} className="mt-1" />
                </div>
            </div>

            <fieldset>
                <legend className="text-sm font-medium text-gray-700">Tags</legend>
                <div className="mt-2 flex flex-wrap gap-2">{data.tag_ids.map((id) => { const tag = tagOptions.find((t) => Number(t.id) === Number(id)); return tag && <span key={tag.id} className="rounded-full bg-indigo-100 px-3 py-1 text-sm">{tag.name}<button type="button" aria-label={`Remove ${tag.name}`} className="ml-2" onClick={() => toggleTag(tag.id)}>×</button></span>; })}</div>
                <input aria-label="Search tags" value={tagSearch} onChange={(e) => setTagSearch(e.target.value)} onKeyDown={(e) => { if (e.key === 'Enter' && tagSearch.trim() && !tagOptions.some((t) => t.name.toLowerCase() === tagSearch.trim().toLowerCase())) { e.preventDefault(); setQuick('tag'); } }} placeholder="Search or press Enter to create a tag" className="mt-2 block w-full rounded-md border-gray-300 text-sm" />
                <div className="mt-2 flex max-h-32 flex-wrap gap-2 overflow-y-auto">{tagOptions.filter((t) => t.name.toLowerCase().includes(tagSearch.toLowerCase()) && !data.tag_ids.includes(t.id)).map((t) => <button type="button" key={t.id} className="rounded border px-2 py-1 text-sm" onClick={() => toggleTag(t.id)}>{t.name}</button>)}</div>
                <InputError message={errors.tag_ids} className="mt-1" />
            </fieldset>

            <div className="flex flex-wrap gap-6">
                {[
                    ['is_featured', 'Featured'],
                    ['is_breaking', 'Breaking news'],
                    ['on_homepage', 'Show on homepage'],
                ].map(([key, label]) => (
                    <label key={key} className="flex items-center gap-2 text-sm">
                        <input type="checkbox" checked={data[key]} onChange={(e) => setData(key, e.target.checked)} className="rounded border-gray-300" />
                        {label}
                    </label>
                ))}
            </div>

            <div>
                <InputLabel htmlFor="image" value="Cover image (JPG, PNG, WebP, max 5 MB)" />
                <ImageDropzone id="image" value={data.image} currentUrl={article?.thumb_url} onChange={(file) => setData('image', file)} onRemoveCurrent={() => setData('remove_image', true)} error={errors.image} />
            </div>

            <div className="flex items-center gap-4">
                <PrimaryButton disabled={processing}>{isEdit ? 'Save changes' : 'Create article'}</PrimaryButton>
                <Link href={route('admin.articles.index')} className="text-sm text-gray-600 hover:underline">Cancel</Link>
            </div>
            {quick && <QuickAdd type={quick} initial={quick === 'tag' ? tagSearch : ''} close={() => setQuick(null)} onCreated={(record) => { if (quick === 'category') { setCategoryOptions((items) => [...items, record]); setData('category_id', record.id); } if (quick === 'author') { setAuthorOptions((items) => [...items, record]); setData('author_id', record.id); } if (quick === 'tag') { setTagOptions((items) => [...items, record]); setData('tag_ids', [...data.tag_ids, record.id]); setTagSearch(''); } setQuick(null); }} />}
        </form>
    );
}

function QuickAdd({ type, initial, close, onCreated }) {
    const [name, setName] = useState(initial); const [error, setError] = useState(''); const [saving, setSaving] = useState(false);
    const submit = async (e) => { e.preventDefault(); setSaving(true); setError(''); const response = await fetch(route(`admin.${type}s.quick`), { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-XSRF-TOKEN': decodeURIComponent(document.cookie.split('; ').find((c) => c.startsWith('XSRF-TOKEN='))?.split('=')[1] ?? '') }, body: JSON.stringify({ name }) }); const json = await response.json(); setSaving(false); if (!response.ok) return setError(json.errors?.name?.[0] ?? 'Could not create this item.'); onCreated(json[type]); };
    return <div className="fixed inset-0 z-20 flex items-center justify-center bg-black/40 p-4" role="dialog" aria-modal="true" aria-labelledby="quick-title"><form onSubmit={submit} className="w-full max-w-sm space-y-4 rounded-lg bg-white p-5 shadow-xl"><h2 id="quick-title" className="text-lg font-semibold">New {type}</h2><input autoFocus value={name} onChange={(e) => setName(e.target.value)} aria-label={`${type} name`} className="block min-h-11 w-full rounded border-gray-300" />{error && <p role="alert" className="text-sm text-red-600">{error}</p>}<div className="flex justify-end gap-2"><button type="button" className="min-h-11 px-3" onClick={close}>Cancel</button><button disabled={saving} className="min-h-11 rounded bg-indigo-700 px-4 text-white">Create</button></div></form></div>;
}
