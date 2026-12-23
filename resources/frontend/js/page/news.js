import jQuery from "jquery";
window.$ = jQuery;
import Swiper, { Pagination } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

class news {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {
            new Swiper(".giai-phap-bao-hiem", {
                modules: [Pagination],
                slidesPerView: 1.14899,
                spaceBetween: 15,
                autoHeight: false,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
                breakpoints: {
                    425: {
                        slidesPerView: 2.5,
                        spaceBetween: 16,
                        allowSlideNext: true,
                        allowSlidePrev: true,
                        grid: {
                            rows: 1,
                        },
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 18,
                        allowSlideNext: true,
                        allowSlidePrev: true,
                        grid: {
                            rows: 1,
                        },
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    },
                    960: {
                        centeredSlides: false,
                        slidesPerView: 3,
                        spaceBetween: 18,
                    },

                },
            });
            new Swiper(".list-news", {
                modules: [Pagination],
                slidesPerView: 1.14899,
                spaceBetween: 15,
                autoHeight: false,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
                breakpoints: {
                    576: {
                        slidesPerView:2.5,
                        spaceBetween: 16,
                        allowSlideNext: true,
                        allowSlidePrev: true,
                        grid: {
                            rows: 1,
                        },
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    },
                    768: {
                        slidesPerView:2.5,
                        spaceBetween: 18,
                        allowSlideNext: true,
                        allowSlidePrev: true,
                        grid: {
                            rows: 1,
                        },
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    },
                    960: {
                        centeredSlides: false,
                        slidesPerView: 4,
                        spaceBetween: 24,
                    },

                },
            });
        });
    }
}

$(() => {
    new news();
});
