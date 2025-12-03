import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        const layouts = import.meta.glob('./Layouts/**/*.vue', { eager: true });
        
        // Tentar encontrar a página primeiro
        const pagePath = `./Pages/${name}.vue`;
        const page = pages[pagePath];
        
        if (page) {
            return page;
        }
        
        // Se não encontrar, tentar layouts
        const layoutPath = `./Layouts/${name}.vue`;
        const layout = layouts[layoutPath];
        
        if (layout) {
            return layout;
        }
        
        // Fallback para o método padrão
        return resolvePageComponent(`./Pages/${name}.vue`, pages);
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
