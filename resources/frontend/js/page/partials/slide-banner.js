import jQuery from "jquery";
window.$ = jQuery;
import Swiper, { Pagination } from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

class slideBanner {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {
            const swiper = new Swiper('.slide-banner', {
                loop: false,
                slidesPerView: 1,

                modules: [Pagination],

                pagination: {
                    el: '.swiper-pagination-banner',
                    clickable: true,
                },
                breakpoints: {
                    // when window width is >= 320px
                    320: {
                        slidesPerView: 1
                    }
                }
            });
        });
    }
}

$(() => {
    new slideBanner();
});
