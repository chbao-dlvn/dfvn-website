// core version + navigation, pagination modules:
import Swiper, { Navigation, Pagination } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import "swiper/css/grid";
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import { renderDistributeSlider } from './partials/distribute-channel.js';
import { renderProductPackageSlider } from './partials/product-package-slider.js';

renderDistributeSlider(Swiper, Pagination);
renderProductPackageSlider(Swiper, Pagination, ".san-pham-bo-tro", ".swiper-pagination-san-pham-bo-tro")

new Swiper(".advantagesSwiper", {
    modules: [Navigation, Pagination],
    slidesPerView: 1,
    spaceBetween: 10,
    loop: false,
    allowSlideNext: false,
    allowSlidePrev: false,
    pagination: {
        el: "",
        clickable: false,
    },
    grid: {
        rows: 5,
    },
    breakpoints: {
        768: {
            slidesPerView: 2,
            spaceBetween: 15,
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
        1024: {
            slidesPerView: 3,
            spaceBetween: 20,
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
        1200: {
            slidesPerView: 4.21655,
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
    },
});

new Swiper(".giai-phap-bao-hiem", {
    modules: [Pagination],
    slidesPerView: 1.22829,
    spaceBetween: 16,
    autoHeight: true,
    pagination: {
        el: ".swiper-pagination-add-on-product",
        clickable: true,
    },
    breakpoints: {
        576: {
            slidesPerView: 1.9034,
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
            slidesPerView: 2.337,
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

new Swiper(".introduce-swiper", {
    modules: [Pagination],
    slidesPerView: 2,
    slidesPerGroup: 2,
    slidesPerColumn: 1,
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
  });

let id =  $('.hotnews-js').attr('data-id');
if(id == 5 || id == 7 || id == 6){
    $.ajax({
        type: "POST",
        url: "/api/news/product",
        data : {id:  id},
        dataType: "json",
        success: function (msg) {
            if(msg.status == 'success'){
                $('.hotnews-js').removeClass('d-none');
                $('.hotnews-content-js').html(msg.data);
            }
        },
    });
}



