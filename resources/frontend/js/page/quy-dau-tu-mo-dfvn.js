
// core version + navigation, pagination modules:
import Swiper, { Pagination, Navigation } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import "swiper/css/grid";
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'jquery-validation'

new Swiper(".advantagesSwiper", {
    modules: [Navigation, Pagination],
    slidesPerView: 1.3,
    spaceBetween: 10,
    autoHeight: true,
    pagination: {
        el: ".swiper-pagination-add-on-product.chance-experiment",
        clickable: true,
    },
    breakpoints: {
        768: {
            slidesPerView: 2.7,
            spaceBetween: 15,
        },
        1024: {
            slidesPerView: 3.2,
            spaceBetween: 20,
        },
        1200: {
            slidesPerView: 4,
            spaceBetween: 18,
        },
    },
});
