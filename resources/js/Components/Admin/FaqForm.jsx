import { useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';

export default function FaqForm({ faq = null }) {
    const form = useForm({ question: faq?.question ?? '', answer: faq?.answer ?? '', sort_order: faq?.sort_order ?? 0, is_active: faq?.is_active ?? true });
    const submit = (event) => { event.preventDefault(); form.submit(faq ? 'put' : 'post', faq ? route('admin.faqs.update', faq.id) : route('admin.faqs.store')); };
    return <form onSubmit={submit} className="max-w-3xl space-y-5 rounded-lg bg-white p-6 shadow-sm"><Field label="Question" name="question" value={form.data.question} error={form.errors.question} onChange={(e) => form.setData('question', e.target.value)} /><div><label htmlFor="answer" className="font-medium">Answer</label><textarea id="answer" rows="8" value={form.data.answer} onChange={(e) => form.setData('answer', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300" /><InputError message={form.errors.answer} /></div><Field label="Position" name="sort_order" type="number" value={form.data.sort_order} error={form.errors.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} /><label className="flex min-h-11 items-center gap-3"><input type="checkbox" checked={form.data.is_active} onChange={(e) => form.setData('is_active', e.target.checked)} /> Active</label><button type="submit" disabled={form.processing} className="inline-flex min-h-11 rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Save FAQ</button></form>;
}

function Field({ label, name, type = 'text', value, error, onChange }) { return <div><label htmlFor={name} className="font-medium">{label}</label><input id={name} name={name} type={type} value={value} onChange={onChange} className="mt-1 block w-full rounded-md border-gray-300" /><InputError message={error} className="mt-1" /></div>; }
