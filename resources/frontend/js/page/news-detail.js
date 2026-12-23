import jQuery from "jquery";
window.$ = jQuery;
import Swiper, { Pagination } from 'swiper';
import * as bootstrap from "bootstrap";

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import {Fancybox} from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";

class news {
    constructor() {
        this._init();
    }

    _init() {

        $(document).ready(function () {

            let $modalToggle = new bootstrap.Tooltip($("[data-toggle='tooltip']"), {

            })


            new Swiper('.swiper-related', {
                // Optional parameters
                loop: true,
                slidesPerView: 4,
                spaceBetween: 24,
                modules: [Pagination],

                // If we need pagination
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },

                breakpoints: {
                    // when window width is >= 320px
                    200: {
                        slidesPerView: 1.14899,
                        spaceBetween: 15,
                    },
                    320: {
                        slidesPerView: 1.14899,
                        spaceBetween: 15,
                    },
                    // when window width is >= 640px
                    640: {
                        slidesPerView:2.5,
                        spaceBetween: 16,
                    },
                    768: {
                        slidesPerView:2.5,
                        spaceBetween: 18,
                    },
                    992: {
                        slidesPerView: 4,
                        spaceBetween: 18
                    },
                    1440: {
                        slidesPerView: 4,
                        spaceBetween: 24
                    }
                }
            });

            let $img = $('.main-content-news img');
            if ($img.length > 0){
                $img.each(function( index ) {
                    let parent = $(this).closest('a');
                    if (parent.length <= 0){
                        let caption = $( this ).attr('title');
                        if (caption === undefined || caption === '')
                            caption = $( this ).attr('alt');
                        if (caption === undefined || caption === '')
                            caption = '';

                        let alt = $(this).attr('alt') !== undefined ? $(this).attr('alt') : '';
                        let title = $(this).attr('title') !== undefined ? $(this).attr('title') : '';
                        let style = $(this).attr('style') !== undefined ? $(this).attr('style') : '';

                        let a = `<a href="`+$( this ).attr('src')+`" data-fancybox="gallery" data-caption="`+caption+`">
                                <img loading="lazy" style="`+style+`" title="`+title+`" width="auto" height="auto" alt="`+alt+`" src="`+$( this ).attr('src')+`" />
                            </a>`;

                        if (caption !== '')
                            a += `<div class="caption-img"><span class="caption">`+caption+`</span></div>`;

                        $(a).insertAfter($(this));
                        $(this).remove();
                    }
                });
            }

            Fancybox.bind('[data-fancybox="gallery"]', {
                overlayOpacity  : 0.5, // Set opacity to 0.8
                overlayColor    : "#B5AC9C", // Set color to Black
                helpers : {
                    overlay: {
                        opacity: 0.5, // or the opacity you want
                        css: {'background-color': '#B5AC9C'} // or your preferred hex color value
                    } // overlay
                }
            });
        });

        $('.copy-link').click(function () {
            var inputc = document.body.appendChild(document.createElement("input"));
            inputc.value = window.location.href;
            inputc.select();
            document.execCommand('copy');
            inputc.parentNode.removeChild(inputc);
            $(this).find('span').css('display', 'block');

            setTimeout(function () {
                $('.copy-link span').css('display', 'none')
            },1500)
        })

        let bottomOfArticle = $("#detect-scroll");
        //console.log(bottomOfArticle.offset().top);
        //console.log(bottomOfArticle.position().top);

        $(document).on( 'scroll', function(){

            if (window.pageYOffset > 100 && window.pageYOffset < bottomOfArticle.position().top - 300) {
                $('.swap-icon-social-custom').fadeIn();
            } else {
                $('.swap-icon-social-custom').fadeOut();
            }
        });
    }

}

$(() => {
    new news();
});
