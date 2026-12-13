import { initReveal } from './reveal';
import { initSpot } from './spot';
import { initPageExtras } from './page-extras';
import { initHeader } from './header';
import { initForms } from './forms';
import { initMenus } from './menus';
import { initCalculator, initCertificates, initTransport } from './calculator';
import { initHaulSlider } from './haul';
import { initHeroCarousel } from './carousels';

function boot() {
    initHeader();
    initHeroCarousel();
    initForms();
    initMenus();
    initCalculator();
    initTransport();
    initHaulSlider();
    initCertificates();
    initReveal();
    initSpot();
    initPageExtras();
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
