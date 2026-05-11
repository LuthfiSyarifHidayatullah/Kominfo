import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp, Link } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = import.meta.env.VITE_APP_NAME || 'Portal Diskominfo';

createInertiaApp({
    title: (title) => (title ? `${title} — ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .component('Link', Link);

        // Directive v-click-outside: panggil handler saat klik di luar element.
        // Listener dipasang di tick berikutnya agar event yang membuka dropdown
        // tidak ikut men-trigger close-nya (race condition umum).
        app.directive('click-outside', {
            mounted(el, binding) {
                el.__vcoHandler = (event) => {
                    if (!(el === event.target || el.contains(event.target))) {
                        binding.value(event);
                    }
                };
                // Delay agar event klik "pembuka" tidak langsung menutupnya
                setTimeout(() => {
                    document.addEventListener('click', el.__vcoHandler);
                }, 0);
            },
            unmounted(el) {
                document.removeEventListener('click', el.__vcoHandler);
            },
        });

        app.mount(el);
    },
    progress: {
        color: '#1d4ed8',
        showSpinner: true,
    },
});
