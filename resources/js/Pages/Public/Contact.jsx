import { Head, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import InputError from '@/Components/InputError';
import PublicLayout from '@/Layouts/PublicLayout';
import Recaptcha from '@/Components/Recaptcha';

export default function Contact() {
    const { site, flash = {} } = usePage().props;
    const [recaptchaReset, setRecaptchaReset] = useState(0);
    const { data, setData, post, processing, errors, reset } = useForm({ name: '', email: '', subject: '', message: '', website: '', recaptcha_token: '' });
    const submit = (event) => { event.preventDefault(); post(route('contact.store'), { preserveScroll: true, onSuccess: () => reset(), onFinish: () => { reset('recaptcha_token'); setRecaptchaReset((value) => value + 1); } }); };

    return (
        <PublicLayout>
            <Head title="Contact" />
            <div className="grid gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
                <section className="rounded-lg bg-white p-6 shadow-sm sm:p-8"><h1 className="text-3xl font-bold tracking-tight">Contact us</h1><p className="mt-2 text-gray-600">Send us a message and our team will get back to you.</p>{flash.success && <p role="status" className="mt-4 rounded-md bg-green-50 px-4 py-3 text-green-700">{flash.success}</p>}<form onSubmit={submit} className="mt-6 space-y-4"><Field label="Name" name="name" value={data.name} error={errors.name} onChange={(e) => setData('name', e.target.value)} required /><Field label="Email" name="email" type="email" value={data.email} error={errors.email} onChange={(e) => setData('email', e.target.value)} required /><Field label="Subject" name="subject" value={data.subject} error={errors.subject} onChange={(e) => setData('subject', e.target.value)} /><div><label htmlFor="message" className="font-medium">Message</label><textarea id="message" value={data.message} onChange={(e) => setData('message', e.target.value)} rows="6" maxLength="2000" className="mt-1 block w-full rounded-md border-gray-300" required /><InputError message={errors.message} className="mt-1" /></div><div className="hidden" aria-hidden="true"><label htmlFor="website">Website</label><input id="website" tabIndex="-1" autoComplete="off" value={data.website} onChange={(e) => setData('website', e.target.value)} /></div>{site?.recaptcha_site_key && <><Recaptcha onToken={(token) => setData('recaptcha_token', token)} resetSignal={recaptchaReset} /><InputError message={errors.recaptcha_token} className="mt-1" /></>}<button type="submit" disabled={processing} className="inline-flex min-h-11 rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">Send message</button></form></section>
                <aside className="h-fit rounded-lg bg-white p-6 shadow-sm"><h2 className="text-xl font-bold">Contact information</h2><dl className="mt-4 space-y-4 text-sm">{site?.contact?.email && <div><dt className="font-semibold">Email</dt><dd className="break-words text-gray-600">{site.contact.email}</dd></div>}{site?.contact?.phone && <div><dt className="font-semibold">Phone</dt><dd className="text-gray-600">{site.contact.phone}</dd></div>}{site?.contact?.address && <div><dt className="font-semibold">Address</dt><dd className="whitespace-pre-wrap text-gray-600">{site.contact.address}</dd></div>}</dl></aside>
            </div>
        </PublicLayout>
    );
}

function Field({ label, name, type = 'text', value, error, onChange, required = false }) { return <div><label htmlFor={name} className="font-medium">{label}</label><input id={name} name={name} type={type} value={value} onChange={onChange} required={required} className="mt-1 block w-full rounded-md border-gray-300" /> <InputError message={error} className="mt-1" /></div>; }
