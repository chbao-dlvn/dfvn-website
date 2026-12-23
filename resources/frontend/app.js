import jQuery from "jquery";
window.$ = jQuery;

import.meta.glob(["./images/**", "./fonts/**"]);

// import "../backend/js/filemanager.js";

import lottie from "lottie-web";
import { defineElement } from "lord-icon-element";

// define "lord-icon" custom element with default properties
defineElement(lottie.loadAnimation);

const tingtang = localStorage.getItem("tingtang");

if(tingtang != 1)
    $('.popup_cookies-js').removeClass('d-none')
$('.popup_cookies__btn_ok-js').on('click', function () {
    localStorage.setItem("tingtang", 1);
    $('.popup_cookies-js').remove()
});
