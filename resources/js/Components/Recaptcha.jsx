import { useEffect, useRef } from 'react';
import { usePage } from '@inertiajs/react';

export default function Recaptcha({ onToken, resetSignal = 0 }) {
    const { site } = usePage().props;
    const container = useRef(null);
    const widget = useRef(null);
    const siteKey = site?.recaptcha_site_key;

    useEffect(() => {
        if (!siteKey) return undefined;
        const render = () => {
            if (window.grecaptcha && container.current && widget.current === null) {
                widget.current = window.grecaptcha.render(container.current, {
                    sitekey: siteKey,
                    callback: onToken,
                    'expired-callback': () => onToken(''),
                    'error-callback': () => onToken(''),
                });
            }
        };
        const existing = document.getElementById('recaptcha-script');
        if (existing) {
            existing.addEventListener('load', render);
            render();
        } else {
            const script = document.createElement('script');
            script.id = 'recaptcha-script';
            script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
            script.async = true;
            script.defer = true;
            script.onload = render;
            document.head.appendChild(script);
        }
        return () => existing?.removeEventListener('load', render);
    }, [siteKey, onToken]);

    useEffect(() => {
        if (widget.current !== null && window.grecaptcha) {
            window.grecaptcha.reset(widget.current);
            onToken('');
        }
    }, [resetSignal]);

    return siteKey ? <div ref={container} className="min-h-[78px]" aria-label="Security verification" /> : null;
}
