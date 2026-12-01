import { Head } from '@inertiajs/react';
import Markdown from '@/Components/Markdown';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Page({ page }) {
    return (
        <PublicLayout>
            <Head title={page.title} />
            <article className="mx-auto max-w-3xl space-y-6 rounded-lg bg-white p-6 shadow-sm sm:p-10">
                <h1 className="break-words text-3xl font-bold tracking-tight sm:text-4xl">{page.title}</h1>
                <Markdown className="prose max-w-none break-words">{page.content}</Markdown>
            </article>
        </PublicLayout>
    );
}
