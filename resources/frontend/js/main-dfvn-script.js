import { Modal } from 'bootstrap';
import lottie from "lottie-web";
import { defineElement } from "lord-icon-element";
import flatpickr from "flatpickr";
import 'flatpickr/dist/flatpickr.min.css'
import { Vietnamese } from "flatpickr/dist/l10n/vn.js"

(function ($) {

class main {
    constructor() {
        // define "lord-icon" custom element with default properties
        defineElement(lottie.loadAnimation);
        this._setting();
    }

    _setting() {

        $(document).ready(function () {
            let currentPath = window.location.pathname;
            if (currentPath.startsWith('/vi') || currentPath.startsWith('/en')) {
                currentPath = currentPath.substring(3);
            }

            $('.nav-language a').each(function() {
                let href = $(this).attr('href');
                if (href.includes('/en')) {
                    $(this).attr('href', '/en' + currentPath);
                } else if (href.includes('/vi')) {
                    $(this).attr('href', '/vi' + currentPath);
                }
            });

            $(".icon-play").click(function () {

                let dataVideo = $(this).attr('data-video');
                let bodyModal = $("#modalVideo .modal-body");
                bodyModal.html('<iframe width="100%" height="100%" src="'+ dataVideo +'?autoplay=1" title="Video"\n' +
                    '                            frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>');
                new Modal(document.getElementById('modalVideo' )).show();
            })

            var myModalEl = document.getElementById('modalVideo')
            myModalEl.addEventListener('hidden.bs.modal', function (event) {
                $("#modalVideo .modal-body").html('');
            })

            $(".edit-setting-js").click(function () {

                let id = $(this).attr('data-id');
                let key = $(this).attr('data-key');

                $.post(
                    $('#formData').attr('data-action'),
                    {
                        'id' : id,
                        'key' : key,
                    },
                    function(data){
                        if(data.error == 0){
                            $('#formData').html(data.html);
                            new Modal(document.getElementById('modalSetting' +'-'+id )).show();

                            $(".settingFormJs").submit( function (e) {

                                e.preventDefault();
                                $.post(
                                    $(this).attr('data-action'),
                                    $(this).serialize(),
                                    function(data){
                                        if(data.error == 0){
                                            location.reload();
                                            return;
                                        }
                                        alert('An error occurred, please try again!');
                                    }
                                );
                                return false;
                            });

                            return;
                        }
                        alert('An error occurred, please try again!');
                    }
                );
            });

            if($('.effect-hover').length > 0){
                $('.effect-hover').hover(
                    function() {
                        let $icon = $(this).find("lord-icon");
                        let color = $icon.attr('colors');
                        let colorHover = $icon.attr('colors-hover');

                        $icon.attr('oldColor', color);
                        $icon.attr('colors', colorHover)

                    }, function() {
                        let $icon = $(this).find("lord-icon");
                        let oldColor = $icon.attr('oldColor');

                        $icon.attr('colors', oldColor)
                    }
                );
            }

            if($('.input-custom').length > 0){
                $('.input-custom').focus(function () {
                    $(this).closest('.input-container').addClass('active')
                })
            }

            document.querySelectorAll(".datetime-picker").forEach(el => {
                const options = {
                    enableTime: false,
                    time_24hr: true,
                    dateFormat: "d/m/Y"
                };
            
                if (window.location.href.includes("/en") == false) {
                    options.locale = "vn";
                }
            
                if (el.hasAttribute("min")) {
                    options.minDate = el.getAttribute("min");
                }
                if (el.hasAttribute("max")) {
                    options.maxDate = el.getAttribute("max");
                }
            
                flatpickr(el, options);
            });
        });
    }
}

$(() => {
    new main();
});

})(jQuery);
