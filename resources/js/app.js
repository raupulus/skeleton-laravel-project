import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Carga diferida de Vue 3 únicamente cuando existe #vue-app en el DOM
const vueRoot = document.getElementById('vue-app');
if (vueRoot) {
    import('vue').then(async ({ createApp }) => {
        const vueApp = createApp({});
        const components = import.meta.glob('./components/**/*.vue');

        for (const [path, loader] of Object.entries(components)) {
            const name = path.split('/').pop().replace('.vue', '');
            const mod = await loader();
            vueApp.component(name, mod.default);
        }

        vueApp.mount(vueRoot);
    });
}
