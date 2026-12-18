import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import heroCarousel from './components/hero-carousel';
import productBrowser from './components/product-browser';
import faqChat from './components/faq-chat';
import initReveal from './reveal';
import initCountUp from './count-up';
import initMotion from './motion';

Alpine.plugin(focus);
Alpine.plugin(collapse);

Alpine.data('heroCarousel', heroCarousel);
Alpine.data('productBrowser', productBrowser);
Alpine.data('faqChat', faqChat);

window.Alpine = Alpine;
Alpine.start();

initReveal();
initCountUp();
initMotion();
