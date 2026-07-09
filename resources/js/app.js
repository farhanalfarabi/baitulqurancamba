import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({
    duration: 700,
    easing: 'ease-out-cubic',
    once: true,
    offset: 60,
});

let dialogRequestId = 0;

function openAppDialog(options) {
    return new Promise((resolve) => {
        const id = ++dialogRequestId;

        window.addEventListener('app-dialog:resolved', function handler(event) {
            if (event.detail.id !== id) return;
            window.removeEventListener('app-dialog:resolved', handler);
            resolve(event.detail.value);
        });

        window.dispatchEvent(new CustomEvent('app-dialog:show', { detail: { id, ...options } }));
    });
}

window.confirmDialog = (options = {}) => openAppDialog({
    type: 'confirm',
    variant: 'danger',
    title: 'Konfirmasi',
    message: 'Apakah Anda yakin?',
    confirmText: 'Ya, Lanjutkan',
    cancelText: 'Batal',
    ...options,
});

window.alertDialog = (options = {}) => openAppDialog({
    type: 'alert',
    variant: 'primary',
    title: 'Informasi',
    message: '',
    confirmText: 'OK',
    cancelText: '',
    ...options,
});

const banner = document.getElementById('top-banner-rotator');
if (banner) {
    const items = JSON.parse(banner.dataset.items || '[]');
    if (items.length > 1) {
        let index = 0;
        const textEl = banner.querySelector('[data-announcement-text]');
        setInterval(() => {
            index = (index + 1) % items.length;
            textEl.textContent = items[index];
        }, 5000);
    }
}
