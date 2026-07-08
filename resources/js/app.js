import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init({
    duration: 700,
    easing: 'ease-out-cubic',
    once: true,
    offset: 60,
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
