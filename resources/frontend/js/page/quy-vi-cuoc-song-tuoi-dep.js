
// core version + navigation, pagination modules:
import Swiper, { Pagination, Navigation } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import "swiper/css/grid";
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import { renderBubbleActiveSlider } from './partials/bubble-active-slider.js';

renderBubbleActiveSlider(Swiper, Pagination, Navigation, ".slide-up-active-center-slider", ".swiper-button-next", ".swiper-button-prev");

