import { useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';

export default function PageForm({ page = null }) {
    const form = useForm({ title: page?.title ?? '', slug: page?.slug ?? '', content: page?.content ?? '', is_published: page?.is_published ?? true });
    const submit = (event) => { event.preventDefault(); form.submit(page ? 'put' : 'post', page ? route('admin.pages.update', page.id) : route('admin.pages.store')); };
    return <form onSubmit={submit} className="max-w-3xl space-y-5 rounded-lg bg-white p-6 shadow-sm"><Field label="Title" name="title" value={form.data.title} error={form.errors.title} onChange={(e) => form.setData('title', e.target.value)} /><Field label="Slug" name="slug" value={form.data.slug} error={form.errors.slug} onChange={(e) => form.setData('slug', e.target.value)} disabled={Boolean(page)} /><div><label htmlFor="content" className="font-medium">Markdown content</label><textarea id="content" rows="16" value={form.data.content} onChange={(e) => form.setData('content', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm" /><InputError message={form.errors.content} /></div><label className="flex min-h-11 items-center gap-3"><input type="checkbox" checked={form.data.is_published} onChange={(e) => form.setData('is_published', e.target.checked)} /> Published</label><button type="submit" disabled={form.processing} className="inline-flex min-h-11 rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Save page</button></form>;
}

function Field({ label, name, value, error, onChange, disabled = false }) { return <div><label htmlFor={name} className="font-medium">{label}</label><input id={name} name={name} value={value} disabled={disabled} onChange={onChange} className="mt-1 block w-full rounded-md border-gray-300 disabled:bg-gray-100" /><InputError message={error} className="mt-1" /></div>; }
