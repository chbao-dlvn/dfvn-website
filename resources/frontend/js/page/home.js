import jQuery from "jquery";
window.$ = jQuery;
import Swiper, { Pagination } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

class home {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {

            $.ajax({
                type: "POST",
                url: "/api/news/home",
                dataType: "json",
                success: function (msg) {
                    if(msg.status == 'success')
                    {
                        $('.hotnews-js').removeClass('d-none');
                        $('.hotnews-content-js').html(msg.data);
                    }
                },
            });

            const swiperSolution = new Swiper('.swiper-solution', {
                // Optional parameters
                loop: true,
                autoHeight: true,
                slidesPerView: 4,
                spaceBetween: 18,
                modules: [Pagination],

                // If we need pagination
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },

                breakpoints: {
                    // when window width is >= 320px
                    200: {
                        slidesPerView: 2,
                        spaceBetween: 14
                    },
                    320: {
                        slidesPerView: 2,
                        spaceBetween: 16
                    },
                    // when window width is >= 640px
                    640: {
                        slidesPerView: 3,
                        spaceBetween: 18
                    },
                    992: {
                        slidesPerView: 4,
                        spaceBetween: 18
                    },
                    1440: {
                        slidesPerView: 4,
                        spaceBetween: 18
                    }
                }
            });
        });
    }
}

$(() => {
    new home();
});
