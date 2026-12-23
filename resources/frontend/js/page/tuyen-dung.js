import jQuery from "jquery";
window.$ = jQuery;
import Swiper, { Pagination, Grid } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/grid';

class tuyenDung {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {
            new Swiper(".giai-phap-bao-hiem", {
                modules: [Pagination],
                slidesPerView: 1,
                spaceBetween: 16,
                autoHeight: true,
                grid: {
                    column: 10000,
                    rows: 1,
                },
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
                breakpoints: {
                    767: {
                        slidesPerView: 2,
                        // grid: {
                        //     //fill: "row",
                        //     rows: 2,
                        // },
                        spaceBetween: 18,
                        pagination: {
                            el: ".swiper-pagination",
                            clickable: true,
                        },
                    },

                },
            });

            const list_new = document.querySelectorAll('.list-news').length;
            if(list_new > 0){
                new Swiper(".list-news", {
                    modules: [Pagination],
                    slidesPerView: 1.14899,
                    spaceBetween: 16,
                    autoHeight: false,
                    pagination: {
                        el: ".swiper-pagination-add-on-product",
                        clickable: true,
                    },
                    breakpoints: {
                        576: {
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
                            slidesPerView: 4,
                            spaceBetween: 24,
                        },

                    },
                });
            }

            const slide_intro = document.querySelectorAll('.slide-intro').length;
            if(slide_intro > 0){
                new Swiper(".slide-intro", {
                    modules: [Pagination],
                    slidesPerView: 2.2,
                    spaceBetween: 16,
                    autoHeight: false,
                    pagination: {
                        el: ".swiper-pagination-add-on-product",
                        clickable: true,
                    },
                    breakpoints: {
                        390: {
                            slidesPerView: 2.2,
                            spaceBetween: 16,
                            pagination: {
                                el: ".swiper-pagination-add-on-product",
                                clickable: true,
                            },
                        },
                        512: {
                            slidesPerView: 3,
                            spaceBetween: 16,
                            pagination: {
                                el: ".swiper-pagination-add-on-product",
                                clickable: true,
                            },
                        }

                    },
                });
            }

        });
    }
}

$(() => {
    new tuyenDung();
});
