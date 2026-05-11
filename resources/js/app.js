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

        // Directive sederhana v-click-outside untuk dropdown
        app.directive('click-outside', {
            beforeMount(el, binding) {
                el.__vcoHandler = (event) => {
                    if (!(el === event.target || el.contains(event.target))) {
                        binding.value(event);
                    }
                };
                document.addEventListener('click', el.__vcoHandler);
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
