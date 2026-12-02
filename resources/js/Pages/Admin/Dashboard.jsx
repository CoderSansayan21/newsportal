import { Head, Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

const cards = [
    ['Total articles', 'articles'],
    ['Published', 'published'],
    ['Drafts', 'drafts'],
    ['Scheduled', 'scheduled'],
    ['Total views', 'views'],
    ['Pending comments', 'pending_comments'],
    ['Users', 'users'],
    ['Subscribers', 'subscribers'],
    ['Unread messages', 'unread_messages'],
];

export default function Dashboard({ stats, topArticles, recentComments, recentMessages }) {
    return (
        <AdminLayout title="Dashboard">
            <Head title="Admin Dashboard" />

            <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
                {cards.map(([label, key]) => (
                    <div key={key} className="rounded-lg bg-white p-4 shadow-sm">
                        <p className="text-sm text-gray-500">{label}</p>
                        <p className="mt-1 text-2xl font-bold">{stats[key]}</p>
                    </div>
                ))}
            </div>

            <div className="mt-6 grid gap-6 lg:grid-cols-2">
                <section className="rounded-lg bg-white p-4 shadow-sm">
                    <h2 className="mb-3 font-semibold">Top articles by views</h2>
                    {Array.isArray(topArticles) && topArticles.length > 0 ? <ul className="divide-y">
                        {topArticles.map((a) => (
                            <li key={a.id} className="flex justify-between gap-4 py-2 text-sm">
                                <Link href={route('admin.articles.edit', a.id)} className="hover:underline">{a.title}</Link>
                                <span className="shrink-0 text-gray-500">{a.views}</span>
                            </li>
                        ))}
                    </ul> : <p className="text-sm text-gray-500">No article views yet.</p>}
                </section>

                <section className="rounded-lg bg-white p-4 shadow-sm">
                    <h2 className="mb-3 font-semibold">Recent comments</h2>
                    {Array.isArray(recentComments) && recentComments.length > 0 ? <ul className="divide-y">
                        {recentComments.map((c) => (
                            <li key={c.id} className="py-2 text-sm">
                                <p>{c.body}</p>
                                <p className="text-gray-500">
                                    {c.user?.name} on {c.article?.title} ({c.status})
                                </p>
                            </li>
                        ))}
                    </ul> : <p className="text-sm text-gray-500">No comments yet.</p>}
                </section>

                <section className="rounded-lg bg-white p-4 shadow-sm">
                    <h2 className="mb-3 font-semibold">Latest messages</h2>
                    {Array.isArray(recentMessages) && recentMessages.length > 0 ? <ul className="divide-y">
                        {recentMessages.map((message) => <li key={message.id} className="py-2 text-sm"><p className="font-medium">{message.subject || 'Message'}</p><p className="text-gray-500">{message.name} · {message.is_read ? 'Read' : 'Unread'}</p></li>)}
                    </ul> : <p className="text-sm text-gray-500">No messages yet.</p>}
                </section>
            </div>
        </AdminLayout>
    );
}

