import { initReveal } from './reveal';
import { initSpot } from './spot';
import { initPageExtras } from './page-extras';
import { initHeader } from './header';
import { initForms } from './forms';
import { initMenus } from './menus';
import { initCertificates, initTransport } from './estimate';
import { initHaulSlider } from './haul';
import { initHeroCarousel } from './carousels';

function boot() {
    initHeader();
    initHeroCarousel();
    initForms();
    initMenus();
    initTransport();
    initHaulSlider();
    initCertificates();
    initReveal();
    initSpot();
    initPageExtras();
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
