import '../css/app.css';


import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

let siteName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => title.includes(siteName) ? title : `${title} | ${siteName}`,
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
