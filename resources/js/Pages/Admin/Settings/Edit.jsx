import { Head, useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';
import AdminLayout from '@/Layouts/AdminLayout';

const groups = {
    General: [['site_name', 'Site name'], ['site_tagline', 'Tagline'], ['site_description', 'Description'], ['footer_text', 'Footer text']],
    Contact: [['contact_email', 'Email'], ['contact_phone', 'Phone'], ['contact_address', 'Address']],
    Social: [['facebook_url', 'Facebook URL'], ['x_url', 'X URL'], ['instagram_url', 'Instagram URL'], ['youtube_url', 'YouTube URL']],
    Analytics: [['google_analytics_id', 'Google Analytics ID'], ['recaptcha_site_key', 'reCAPTCHA site key']],
};

export default function Edit({ settings }) {
    const form = useForm({
        ...Object.fromEntries(Object.keys(groups).flatMap((group) => groups[group].map(([key]) => [key, settings[key] ?? '']))),
        favicon: null,
        remove_favicon: false,
    });

    const submit = (event) => {
        event.preventDefault();
        form.put(route('admin.settings.update'), { forceFormData: true });
    };

    return (
        <AdminLayout title="Settings">
            <Head title="Settings" />
            <form onSubmit={submit} className="space-y-6">
                {Object.entries(groups).map(([group, fields]) => (
                    <section key={group} className="rounded-lg bg-white p-5 shadow-sm">
                        <h2 className="text-lg font-semibold">{group}</h2>
                        <div className="mt-4 grid gap-4 md:grid-cols-2">
                            {fields.map(([key, label]) => (
                                <div key={key}>
                                    <label htmlFor={key} className="font-medium">{label}</label>
                                    {key.includes('description') || key.includes('address') || key.includes('footer') ? <textarea id={key} rows="3" value={form.data[key]} onChange={(event) => form.setData(key, event.target.value)} className="mt-1 block w-full rounded-md border-gray-300" /> : <input id={key} type={key.includes('email') ? 'email' : 'text'} value={form.data[key]} onChange={(event) => form.setData(key, event.target.value)} className="mt-1 block w-full rounded-md border-gray-300" />}
                                    <InputError message={form.errors[key]} className="mt-1" />
                                </div>
                            ))}
                        </div>
                    </section>
                ))}

                <section className="rounded-lg bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Branding</h2>
                    <div className="mt-4 max-w-xl">
                        <label htmlFor="favicon" className="font-medium">Favicon</label>
                        <input id="favicon" type="file" accept=".png,.ico,.webp,image/png,image/x-icon,image/webp" onChange={(event) => form.setData('favicon', event.target.files?.[0] ?? null)} className="mt-1 block w-full rounded-md border border-gray-300 p-2" />
                        <p className="mt-1 text-sm text-gray-500">PNG, ICO, or WebP up to 1 MB.</p>
                        {settings.favicon && <label className="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" checked={form.data.remove_favicon} onChange={(event) => form.setData('remove_favicon', event.target.checked)} /> Remove current favicon</label>}
                        <InputError message={form.errors.favicon} className="mt-1" />
                    </div>
                </section>

                <button type="submit" disabled={form.processing} className="inline-flex min-h-11 rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white">Save settings</button>
            </form>
        </AdminLayout>
    );
}
