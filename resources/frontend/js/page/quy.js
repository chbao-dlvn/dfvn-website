// core version + navigation, pagination modules:
import Swiper, { Pagination, Grid } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/grid';

new Swiper(".listquy-slide", {
    modules: [Pagination, Grid],
    slidesPerView: 1.2,
    grid: {
        // fill: "row",
        rows: 1,
    },
    spaceBetween: 16.6,
    pagination: {
        el: ".swiper-pagination-add-on-product",
        clickable: true,
    },
    breakpoints: {
        768: {
            slidesPerView: 2.3,
            modules: [Pagination, Grid],
            grid: {
                fill: "row",
                rows: 1,
            },

        },
        991: {
            slidesPerView: 3,
            modules: [Pagination, Grid],
            spaceBetween: 16.6,
            grid: {
                fill: "row",
                rows: 2,
            },
            pagination: {
                el: ".swiper-pagination-add-on-product",
                clickable: true,
            },
        },

    },
});
