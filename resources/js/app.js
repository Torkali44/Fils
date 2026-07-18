import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

window.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.hero-swiper')) {
    new Swiper('.hero-swiper', {
      loop: true,
      autoHeight: true,
      autoplay: { delay: 3000, disableOnInteraction: false },
      pagination: { el: '.hero-pagination', clickable: true },
      navigation: { nextEl: '.hero-next', prevEl: '.hero-prev' },
      speed: 600,
    });
  }
});
