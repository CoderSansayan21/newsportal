import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';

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
                    <select id="category_id" className={fieldClass} value={data.category_id} onChange={(e) => setData('category_id', e.target.value)}>
                        <option value="">Select category</option>
                        {categories.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <InputError message={errors.category_id} className="mt-1" />
                </div>
                <div>
                    <InputLabel htmlFor="author_id" value="Author" />
                    <select id="author_id" className={fieldClass} value={data.author_id} onChange={(e) => setData('author_id', e.target.value)}>
                        <option value="">Select author</option>
                        {authors.map((a) => <option key={a.id} value={a.id}>{a.name}</option>)}
                    </select>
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
                <div className="mt-2 flex flex-wrap gap-3">
                    {tags.map((t) => (
                        <label key={t.id} className="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked={data.tag_ids.includes(t.id)} onChange={() => toggleTag(t.id)} className="rounded border-gray-300" />
                            {t.name}
                        </label>
                    ))}
                </div>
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
                {article?.thumb_url && !data.image && (
                    <img src={article.thumb_url} alt="Current cover" className="mt-2 h-24 rounded object-cover" />
                )}
                <input id="image" type="file" accept="image/jpeg,image/png,image/webp" className="mt-2 block w-full text-sm" onChange={(e) => setData('image', e.target.files[0] ?? null)} />
                <InputError message={errors.image} className="mt-1" />
            </div>

            <div className="flex items-center gap-4">
                <PrimaryButton disabled={processing}>{isEdit ? 'Save changes' : 'Create article'}</PrimaryButton>
                <Link href={route('admin.articles.index')} className="text-sm text-gray-600 hover:underline">Cancel</Link>
            </div>
        </form>
    );
}