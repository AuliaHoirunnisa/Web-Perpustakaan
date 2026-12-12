import Alpine from 'alpinejs';
import inlinePdfReader from './pdfReader';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('inlinePdfReader', inlinePdfReader);

    Alpine.store('previewNotice', {
        open: false,
        title: 'Mode Pratinjau — belum terhubung ke database',
        detail: '',
        timeoutId: null,
        show(detail = 'Perubahan pada halaman ini bersifat simulasi antarmuka dan belum tersimpan secara permanen.') {
            this.detail = detail;
            this.open = true;
            if (this.timeoutId) {
                clearTimeout(this.timeoutId);
            }
            this.timeoutId = setTimeout(() => {
                this.open = false;
            }, 4500);
        },
        close() {
            this.open = false;
        },
    });
});

Alpine.start();
