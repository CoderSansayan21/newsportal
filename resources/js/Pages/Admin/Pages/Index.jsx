import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function Index({ pages }) {
    const remove = (id) => { if (confirm('Delete this page?')) router.delete(route('admin.pages.destroy', id)); };
    return <AdminLayout title="Pages"><Head title="Pages" /><div className="mb-4 flex justify-end"><Link href={route('admin.pages.create')} className="inline-flex min-h-11 items-center rounded-md bg-indigo-700 px-4 font-semibold text-white">New page</Link></div><div className="overflow-x-auto rounded-lg bg-white shadow-sm"><table className="min-w-full text-left text-sm"><thead className="border-b bg-gray-50"><tr><th className="p-3">Title</th><th className="p-3">Slug</th><th className="p-3">Status</th><th className="p-3"><span className="sr-only">Actions</span></th></tr></thead><tbody className="divide-y">{pages.data.map((page) => <tr key={page.id}><td className="p-3 font-medium">{page.title}</td><td className="p-3">{page.slug}</td><td className="p-3">{page.is_published ? 'Published' : 'Unpublished'}</td><td className="p-3"><Link href={route('admin.pages.edit', page.id)} className="mr-3 text-indigo-700 underline">Edit</Link><button type="button" onClick={() => remove(page.id)} className="text-red-600 underline">Delete</button></td></tr>)}{pages.data.length === 0 && <tr><td colSpan="4" className="p-6 text-center text-gray-500">No pages found.</td></tr>}</tbody></table></div><Pagination links={pages.links} /></AdminLayout>;
}
