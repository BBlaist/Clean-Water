import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (document.querySelector('#open-recap-dialog')) {
    import('./recap.js');
}
