// import { attr } from "dom7";
import { Modal, Offcanvas } from 'bootstrap';
import flatpickr from "flatpickr";
import 'flatpickr/dist/flatpickr.min.css'
import { Vietnamese } from "flatpickr/dist/l10n/vn.js"
class main {
    constructor() {
        this._menu();
        this._setting();
    }

    _menu() {
        $("#toggle-menu").click(function () {
            let button = $(this);
            let menu = $(".menu-collapse-m");
            toggleMenu(button,menu);
        });

        $(".nav-language").click(function () {
            $(this).find('ul.dropdown-menu').toggleClass('show');
        });

        var offcanvasTop = document.getElementById('offcanvasTop')
        var offcanvasRight = document.getElementById('offcanvasRight')
        var offcanvasSearchAdvance = document.getElementById('offcanvasSearchAdvance')

        if(offcanvasTop !== null){
            offcanvasTop.addEventListener('shown.bs.offcanvas', function () {
                $('.btn-toggler').css({opacity:0,"display":"none"});
                $('.toggle-close').css({opacity:1,"display":"block"});
            })

            offcanvasTop.addEventListener('hidden.bs.offcanvas', function () {
                $('.btn-toggler').css({opacity:1,"display":"block"});
                $('.toggle-close').css({opacity:0,"display":"none"});

                let bsOffcanvasRight = Offcanvas.getInstance(offcanvasRight);
                if (bsOffcanvasRight !== null)
                    bsOffcanvasRight.hide();
            })
        }

        if(offcanvasSearchAdvance !== null){
            offcanvasSearchAdvance.addEventListener('shown.bs.offcanvas', function () {
                $('.search-in-body').addClass('opacity-0');
                $('#offcanvasSearchAdvance .input-keyword').focus();
            })

            offcanvasSearchAdvance.addEventListener('hidden.bs.offcanvas', function () {
                $('.search-in-body').removeClass('opacity-0');
            })

        }

        $('.open-offcanvasRight').click(function () {

            let content = $(this).attr('data-content');
            $('.box-content-2').addClass('d-none');


            $('#' + content).removeClass('d-none');
            var bsOffcanvas2 = new Offcanvas(offcanvasRight)
            bsOffcanvas2.show()
        })

        const tabs = document.querySelectorAll(".tab");

        function tabify(tab) {
            const tabList = tab.querySelector(".tab__list");

            if (tabList) {
                const tabItems = [...tabList.children];
                const tabContent = tab.querySelector(".tab__content");
                const tabContentItems = [...tabContent.children];
                let tabIndex = 0;

                tabIndex = tabItems.findIndex((item, index) => {
                    return [...item.classList].indexOf("is--active") > -1;
                });

                tabIndex > -1 ? (tabIndex = tabIndex) : (tabIndex = 0);

                function setTab(index) {
                    tabItems.forEach((x, index) => x.classList.remove("is--active"));
                    tabContentItems.forEach((x, index) => x.classList.remove("is--active"));

                    tabItems[index].classList.add("is--active");
                    tabContentItems[index].classList.add("is--active");
                }

                tabItems.forEach((x, index) =>
                    x.addEventListener("mouseover", () => setTab(index))
                );
                setTab(tabIndex);
                tab.querySelectorAll(".tab").forEach((tabContent) => tabify(tabContent));
            }
        }

        tabs.forEach(tabify);

        function toggleMenu(button,menu)
        {
            button.toggleClass('opened');
            menu.toggleClass('opened');
            $('header').toggleClass('opened');
            if(!$('body').hasClass('opened')) {
                let $backdrop = $('<div class="modal-backdrop fade show"></div>').appendTo('body');

                $backdrop.click(_ => {
                    $("#toggle-menu").trigger('click');
                });
            }  else {
                $('.modal-backdrop.fade.show').remove();
            }

            $('body').toggleClass('opened');
        }

        window.onload = (function(){
            if (document.documentElement.scrollTop === 0){

                $('.main-header-area').removeClass('on-scroll');
                $('.main-header-area').addClass('on-top');

                // $('.main-header-area').css({
                //     'background-color': 'rgb(255 255 255 / 50%)',
                //     'box-shadow': 'none'
                // });
            }
            else{
                $('.main-header-area').removeClass('on-top');
                $('.main-header-area').addClass('on-scroll');
            }
            window.onscroll = function() {

                if (window.pageYOffset > 1) {
                    $('.main-header-area').addClass('on-scroll');
                    $('.main-header-area').removeClass('on-top');
                    // $('.main-header-area').css({
                    //     'background-color': 'rgb(255 255 255 / 100%)',
                    //     'box-shadow': '0 3px 8px #00000017'
                    // });
                }
                else {
                    // $('.main-header-area').css({
                    //     'background-color': 'rgb(255 255 255 / 50%)',
                    //     'box-shadow': 'none'
                    // });
                    $('.main-header-area').removeClass('on-scroll');
                $('.main-header-area').addClass('on-top');
                }
            }
        })
    }

    _setting() {

        $(document).ready(function () {

            flatpickr(".datetime-picker", {
                enableTime: false,
                time_24hr: true,
                dateFormat: "Y-m-d",
                icons: false,
                locale: Vietnamese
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
            // if($('.r-content-search').length > 0){
            //     $('.input-keyword').focusin(
            //         function(){
            //             $('.r-content-search').addClass('show')
            //         }).focusout(
            //         function(){
            //             $('.r-content-search').removeClass('show')
            //         });
            // }

            // if($('.search-in-body').length > 0 && $(window).width() <= 991){
            //     $('.custom-breadcrumb').css('margin-top', '125px')
            // }

        });

    }
}

$(() => {
    new main();
});
