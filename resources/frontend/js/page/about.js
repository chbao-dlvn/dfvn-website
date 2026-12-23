// core version + navigation, pagination modules:
import Swiper, { Pagination } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import { renderDistributeSlider } from './partials/distribute-channel.js';

renderDistributeSlider(Swiper, Pagination);

new Swiper(".slide-prize", {
    modules: [Pagination],
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: {
            el: ".swiper-pagination-prize",
            clickable: true,
        }
});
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
            280: {
                slidesPerView: 2,
                spaceBetween: 16,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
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


const slide_hoidong = document.querySelectorAll('.swap-hoi-dong-slide').length;
if(slide_hoidong > 0){
    new Swiper(".swap-hoi-dong-slide", {
        modules: [Pagination],
        slidesPerView: 1,
        spaceBetween: 6,
        autoHeight: false,
        loop: false,
        pagination: {
            el: ".swiper-pagination-add-on-product",
            clickable: true,
        },
        breakpoints: {
            390: {
                slidesPerView: 1,
                spaceBetween: 6,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
            512: {
                slidesPerView: 1.2,
                spaceBetween: 16,
                autoHeight: false,
                loop: false,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            },
            767: {
                slidesPerView: 1.5,
                spaceBetween: 16,
                autoHeight: false,
                loop: false,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
            }

        },
    });
}
