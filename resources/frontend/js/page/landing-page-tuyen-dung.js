
// core version + navigation, pagination modules:
import Swiper, { Pagination, Navigation } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import "swiper/css/grid";
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'jquery-validation'

import { renderBubbleActiveSlider } from './partials/bubble-active-slider.js';
import * as bootstrap from "bootstrap";

renderBubbleActiveSlider(Swiper, Pagination, Navigation, ".slide-up-active-center-slider", ".swiper-button-next", ".swiper-button-prev");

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

new Swiper(".testimonial-slider .swiper", {
    modules: [Navigation, Pagination],
    slidesPerView: 1,
    spaceBetween: 10,
    pagination: {
        el: ".swiper-pagination-add-on-product",
        clickable: true,
    },
    breakpoints: {
        768: {
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: {
            slidesPerView: 2,
            spaceBetween: 20,
        },
        1400: {
            slidesPerView: 2.51,
            spaceBetween: 18,
        },
    },
});
new Swiper(".giai-phap-bao-hiem", {
    modules: [Pagination],
    slidesPerView: 1,
    spaceBetween: 16,
    autoHeight: true,
    grid: {
        rows: 1,
    },
    pagination: {
        el: ".swiper-pagination-add-on-product",
        clickable: true,
    },
    breakpoints: {
        767: {
            slidesPerView: 2,
            grid: {
                rows: 1,
            },
            spaceBetween: 18,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        },

    },
});

let $modalToggle = new bootstrap.Modal(document.getElementById('modalSendContactSuccess'), {
    keyboard: false
})

$("#formNopHS").validate({
    rules: {
        name: "required",
        phone: {
            required: true,
            digits: true,
            maxlength: 10,
            minlength: 10,
        },
        email: {
            required: true,
            email: true
        },
        job: "required",
        agree: "required",
    },

    messages: {
        name: "Thông tin bắt buộc",
        phone: {
            required: "Thông tin bắt buộc",
            digits: "Sai định dạng số điện thoại",
            maxlength: 'Sai định dạng số điện thoại',
            minlength: 'Sai định dạng số điện thoại'
        },
        email: {
            required: 'Thông tin bắt buộc',
            email: 'Sai định dạng email'
        },
        job: "Thông tin bắt buộc",
        agree: "Thông tin bắt buộc",
    },

    submitHandler: function(form , event) {
        event.preventDefault();
        $('form :submit').prop('disabled', true);
        $.ajax({
            url: '/api/form-career',
            type: 'POST',
            data: new FormData(form),
            success: function (data) {
                if(data.status  === 'success'){
                    return $modalToggle.show();
                    //return location.reload();
                }
                $('form :submit').prop('disabled', false);
                return alert(data.mss);
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }
});

let myModal = document.getElementById('modalSendContactSuccess')
myModal.addEventListener('hidden.bs.modal', function (event) {
    location.reload();
})
$('#regen-captcha').on('click', function(e){
    e.preventDefault();

    var anchor = $(this);
    var captcha = anchor.prev('img');

    $.ajax({
        type: "GET",
        url: '/reset_captcha',
    }).done(function( msg ) {
        captcha.attr('src', msg);
    });
});
