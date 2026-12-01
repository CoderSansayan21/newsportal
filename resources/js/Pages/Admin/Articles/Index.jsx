import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function Index({ articles, filters, categories }) {
    const [search, setSearch] = useState(filters.q ?? '');

    const apply = (params) =>
        router.get(route('admin.articles.index'), { ...filters, ...params }, { preserveState: true, replace: true });

    const remove = (id) => {
        if (confirm('Delete this article? This cannot be undone.')) {
            router.delete(route('admin.articles.destroy', id));
        }
    };

    return (
        <AdminLayout title="Articles">
            <Head title="Articles" />

            <div className="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div className="flex flex-col gap-2 sm:flex-row">
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            apply({ q: search });
                        }}
                        role="search"
                    >
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search title..."
                            aria-label="Search articles"
                            className="w-full rounded-md border-gray-300 text-sm"
                        />
                    </form>
                    <select
                        value={filters.status ?? ''}
                        onChange={(e) => apply({ status: e.target.value })}
                        aria-label="Filter by status"
                        className="rounded-md border-gray-300 text-sm"
                    >
                        <option value="">All statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                    <select
                        value={filters.category_id ?? ''}
                        onChange={(e) => apply({ category_id: e.target.value })}
                        aria-label="Filter by category"
                        className="rounded-md border-gray-300 text-sm"
                    >
                        <option value="">All categories</option>
                        {categories.map((c) => (
                            <option key={c.id} value={c.id}>{c.name}</option>
                        ))}
                    </select>
                </div>
                <Link
                    href={route('admin.articles.create')}
                    className="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-500"
                >
                    New article
                </Link>
            </div>

            <div className="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table className="min-w-full text-left text-sm">
                    <thead className="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th className="p-3">Article</th>
                            <th className="p-3">Category</th>
                            <th className="p-3">Status</th>
                            <th className="p-3">Flags</th>
                            <th className="p-3">Published</th>
                            <th className="p-3"><span className="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody className="divide-y">
                        {articles.data.map((a) => (
                            <tr key={a.id}>
                                <td className="p-3">
                                    <div className="flex items-center gap-3">
                                        {a.thumb_url && (
                                            <img src={a.thumb_url} alt="" width="64" height="40" loading="lazy" decoding="async" className="h-10 w-16 rounded object-cover" />
                                        )}
                                        <div>
                                            <p className="font-medium">{a.title}</p>
                                            <p className="text-gray-500">{a.author}</p>
                                        </div>
                                    </div>
                                </td>
                                <td className="p-3">{a.category}</td>
                                <td className="p-3 capitalize">{a.status}</td>
                                <td className="p-3">
                                    {a.is_featured && <span className="mr-1 rounded bg-yellow-100 px-2 py-1 text-xs">Featured</span>}
                                    {a.is_breaking && <span className="rounded bg-red-100 px-2 py-1 text-xs">Breaking</span>}
                                </td>
                                <td className="p-3 whitespace-nowrap">{a.published_at ?? '-'}</td>
                                <td className="p-3 whitespace-nowrap">
                                    <Link href={route('admin.articles.edit', a.id)} className="mr-3 text-indigo-700 hover:underline">Edit</Link>
                                    <button type="button" onClick={() => remove(a.id)} className="text-red-600 hover:underline">Delete</button>
                                </td>
                            </tr>
                        ))}
                        {articles.data.length === 0 && (
                            <tr>
                                <td colSpan="6" className="p-6 text-center text-gray-500">No articles found.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            <Pagination links={articles.links} />
        </AdminLayout>
    );
}
