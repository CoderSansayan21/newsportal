import '../css/app.css';


import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

let siteName = '';

const formatTitle = (title) => {
    if (!siteName) return title;
    if (window.location.pathname.startsWith('/admin')) {
        return title.includes(` | Admin | ${siteName}`) ? title : `${title} | Admin | ${siteName}`;
    }

    return title.includes(siteName) ? title : `${title} | ${siteName}`;
};

createInertiaApp({
    title: formatTitle,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.jsx`,
            import.meta.glob('./Pages/**/*.jsx'),
        ),
    setup({ el, App, props }) {
        siteName = props.initialPage.props.site?.name || siteName;
        router.on('success', ({ detail }) => {
            siteName = detail.page.props.site?.name || siteName;
            const analyticsId = detail.page.props.site?.analytics_id;
            if (window.gtag && analyticsId) {
                window.gtag('config', analyticsId, { page_path: detail.page.url });
            }
        });
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});
