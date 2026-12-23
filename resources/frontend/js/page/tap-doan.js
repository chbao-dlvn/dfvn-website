import jQuery from "jquery";
window.$ = jQuery;

// core version + navigation, pagination modules:
import Swiper from 'swiper';
import { Thumbs, Navigation,Pagination, Controller, Autoplay } from 'swiper';
import 'swiper/css';
import 'swiper/css/free-mode';
import 'swiper/css/navigation';
import 'swiper/css/thumbs';
import 'swiper/css/pagination';
import 'swiper/css/bundle';

var swiper = new Swiper(".mySwiper", {
    loop: false,
    spaceBetween: 10,
    slidesPerView: 2.5,
    freeMode: true,
    watchSlidesProgress: true,
    modules: [Thumbs, Navigation,Pagination, Controller, Autoplay],
    breakpoints: {
        390: {
            slidesPerView: 2.5,
            spaceBetween: 10,
        },
        512: {
            slidesPerView: 3,
            spaceBetween: 10
        },
        768: {
            slidesPerView: 5,
            spaceBetween: 10
        },
        1200: {
            slidesPerView: 9,
            spaceBetween: 10
        }

    },
});
var swiper2 = new Swiper(".mySwiper2", {
    loop: false,
    spaceBetween: 10,
    noSwiping: true,
    allowTouchMove: false,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    thumbs: {
        swiper: swiper,
    },
    modules: [Thumbs, Navigation,Pagination, Controller, Autoplay],
});

const slide_intro = document.querySelectorAll('.slide-quoc-gia').length;
if(slide_intro > 0){
    new Swiper(".slide-quoc-gia", {
        modules: [Pagination],
        slidesPerView: 1,
        spaceBetween: 16,
        autoHeight: false,
        pagination: {
            el: ".swiper-pagination-add-on-product",
            clickable: true,
        },
        breakpoints: {
            425: {
                slidesPerView: 1.2,
                spaceBetween: 16,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
            512: {
                slidesPerView: 1.5,
                spaceBetween: 16,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 18,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
            1200: {
                slidesPerView: 3,
                spaceBetween: 18,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },

        },
    });
}


