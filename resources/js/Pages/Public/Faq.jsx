import { useState } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';

export default function Faq({ faqs = [] }) {
    const [open, setOpen] = useState(null);

    return (
        <PublicLayout>
            <Head title="FAQ" />
            <div className="mx-auto max-w-3xl space-y-6">
                <header><h1 className="text-3xl font-bold tracking-tight">Frequently asked questions</h1><p className="mt-2 text-gray-600">Answers to common questions about the site.</p></header>
                {faqs.length > 0 ? <div className="divide-y rounded-lg bg-white shadow-sm">{faqs.map((faq) => { const expanded = open === faq.id; return <section key={faq.id}><h2><button type="button" aria-expanded={expanded} aria-controls={`faq-answer-${faq.id}`} onClick={() => setOpen(expanded ? null : faq.id)} className="flex min-h-14 w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">{faq.question}<span aria-hidden="true">{expanded ? '−' : '+'}</span></button></h2>{expanded && <div id={`faq-answer-${faq.id}`} className="px-5 pb-5 text-gray-700"><p className="whitespace-pre-wrap break-words">{faq.answer}</p></div>}</section>; })}</div> : <div className="rounded-lg bg-white p-8 text-center text-gray-600 shadow-sm">No FAQs are available yet.</div>}
            </div>
        </PublicLayout>
    );
}
