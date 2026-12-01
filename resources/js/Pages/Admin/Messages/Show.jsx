import { Head, Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Show({ message }) { return <AdminLayout title="Message"><Head title="Message" /><article className="max-w-3xl space-y-5 rounded-lg bg-white p-6 shadow-sm"><div><h2 className="text-xl font-bold">{message.subject || 'Message'}</h2><p className="mt-1 text-sm text-gray-600">{message.name} · {message.email}</p></div><p className="whitespace-pre-wrap break-words">{message.message}</p><Link href={route('admin.messages.index')} className="inline-flex min-h-11 items-center text-indigo-700 underline">Back to messages</Link></article></AdminLayout>; }
