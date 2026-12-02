import { useEffect, useRef } from 'react';
import { usePage } from '@inertiajs/react';

let recaptchaPromise;

function loadRecaptcha() {
    if (recaptchaPromise) return recaptchaPromise;

    recaptchaPromise = new Promise((resolve) => {
        try {
            const existing = document.getElementById('recaptcha-script');
            const script = existing || document.createElement('script');
            const ready = () => {
                try {
                    const grecaptcha = window.grecaptcha;
                    if (!grecaptcha || typeof grecaptcha.render !== 'function') {
                        resolve(null);
                        return;
                    }

                    if (typeof grecaptcha.ready === 'function') {
                        grecaptcha.ready(() => {
                            try {
                                const readyApi = window.grecaptcha;
                                resolve(readyApi && typeof readyApi.render === 'function' ? readyApi : null);
                            } catch {
                                resolve(null);
                            }
                        });
                    } else {
                        resolve(grecaptcha);
                    }
                } catch {
                    resolve(null);
                }
            };

            if (existing) {
                if (typeof window.grecaptcha?.render === 'function') {
                    ready();
                } else {
                    existing.addEventListener('load', ready, { once: true });
                    existing.addEventListener('error', () => resolve(null), { once: true });
                }
                return;
            }

            script.id = 'recaptcha-script';
            script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
            script.async = true;
            script.defer = true;
            script.onload = ready;
            script.onerror = () => resolve(null);
            document.head.appendChild(script);
        } catch {
            resolve(null);
        }
    });

    return recaptchaPromise;
}

export default function Recaptcha({ onToken, onChange, resetSignal = 0 }) {
    const { site } = usePage().props;
    const container = useRef(null);
    const widget = useRef(null);
    const callback = useRef(onChange || onToken);
    const siteKey = site?.recaptcha_site_key;

    useEffect(() => {
        callback.current = onChange || onToken;
    }, [onChange, onToken]);

    useEffect(() => {
        if (!siteKey) return undefined;

        let mounted = true;
        const notify = (token) => {
            try {
                callback.current?.(token);
            } catch {
                // A form callback must never break page navigation.
            }
        };

        loadRecaptcha().then((grecaptcha) => {
            if (!mounted || !grecaptcha || !container.current || widget.current !== null) return;

            try {
                widget.current = grecaptcha.render(container.current, {
                    sitekey: siteKey,
                    callback: (token) => notify(token),
                    'expired-callback': () => notify(''),
                    'error-callback': () => notify(''),
                });
            } catch {
                widget.current = null;
                notify('');
            }
        }).catch(() => notify(''));

        return () => {
            mounted = false;
            const currentWidget = widget.current;

            if (currentWidget !== null) {
                try {
                    window.grecaptcha?.reset(currentWidget);
                } catch {
                    // The API may already be unavailable during navigation.
                }
            }

            widget.current = null;
            try {
                container.current?.replaceChildren();
            } catch {
                // The container may already have been detached by React.
            }
        };
    }, [siteKey]);

    useEffect(() => {
        if (!siteKey || widget.current === null) return;

        try {
            window.grecaptcha?.reset(widget.current);
        } catch {
            // Reset is best effort when the script failed or is unloading.
        }

        try {
            callback.current?.('');
        } catch {
            // A form callback must never break page navigation.
        }
    }, [resetSignal, siteKey]);

    return siteKey ? <div ref={container} className="min-h-[78px]" aria-label="Security verification" /> : null;
}
