import jQuery from "jquery";
window.$ = jQuery;

import Swiper from 'swiper';
import {Navigation,Pagination,Controller,HashNavigation} from 'swiper';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import Chart from "chart.js/auto";
import flatpickr from "flatpickr";
import 'flatpickr/dist/flatpickr.min.css'
import { Vietnamese } from "flatpickr/dist/l10n/vn.js"

class Tool {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {

            const mySwiper = new Swiper(".mySwiper", {
                modules: [Pagination],
                slidesPerView: 3,
                spaceBetween: 15,
                centeredSlides: true,
                loop: true,
                slideActiveClass: 'item-active',
                pagination: {
                    el: ".swiper-pagination-product",
                    clickable: true,
                },
                breakpoints: {

                    320: {
                        slidesPerView: 1.6,
                        spaceBetween: 15,
                        centeredSlides: true,

                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 16
                    }
                }
            });

            const myQuestion = new Swiper(".myQuestions", {
                modules: [Navigation],
                slidesPerView: 1,
                observer: true,
                observeParents: true,
                autoHeight:true,
                parallax:true,
                allowTouchMove: false,
                // navigation: {
                //     nextEl: ".swiper-button-next",
                //     prevEl: ".swiper-button-prev",
                // },
            });
            $(".btn-reAnswer").click(function () {
                myQuestion.slideTo(0);
                let currentSlide = myQuestion.activeIndex + 1;
                if(currentSlide >= 1 && currentSlide <= 6){
                    if (currentSlide === 1){
                        $('.swiper-button-prev').addClass('swiper-button-disabled');
                        $('.swiper-button-next').removeClass('swiper-button-disabled');
                    }
                    else if (currentSlide === 6){
                        $('.swiper-button-next').addClass('swiper-button-disabled');
                    }
                    else {
                        $('.swiper-button-next').removeClass('swiper-button-disabled');
                        $('.swiper-button-prev').removeClass('swiper-button-disabled');
                    }
                }
                else {
                    $('.swiper-button-next').addClass('swiper-button-disabled');
                    $('.swiper-button-prev').addClass('swiper-button-disabled');
                }
            })

            $('.swiper-button-next').click(function (e) {
                let currentSlide = "question_" + (myQuestion.activeIndex + 1).toString();
                if($("input[name="+currentSlide+"]:checked").val() !== undefined){
                    myQuestion.slideNext();
                    $('.label-error-slide').addClass('d-none');
                }
                else {
                    $('.label-error-slide').removeClass('d-none');
                }
            });

            $('.swiper-button-prev').click(function () {
                myQuestion.slidePrev();
            });

            myQuestion.on('slideChange', function (swiper,e) {
                let currentSlide = myQuestion.activeIndex + 1;
                // console.log(currentSlide);
                if(currentSlide >= 1 && currentSlide <= 6){
                    if (currentSlide === 1){
                        $('.swiper-button-prev').addClass('swiper-button-disabled');
                    }
                    else if (currentSlide === 6){
                        $('.swiper-button-next').addClass('swiper-button-disabled');
                    }
                    else {
                        $('.swiper-button-next').removeClass('swiper-button-disabled');
                        $('.swiper-button-prev').removeClass('swiper-button-disabled');
                    }
                }
                else {
                    $('.swiper-button-next').addClass('swiper-button-disabled');
                    $('.swiper-button-prev').addClass('swiper-button-disabled');
                }

            });

            $('.radio-answer').on('change',function () {
                $('.label-error-slide').addClass('d-none');
            })

            const mySwiperPro = new Swiper(".swiperProduct", {
                modules: [Pagination],
                slidesPerView: 2.5,
                spaceBetween: 18,
                pagination: {
                    el: ".swiper-pagination-product",
                    clickable: true,
                },
                breakpoints: {

                    200: {
                        slidesPerView: 1.4,
                        spaceBetween: 5,
                        observer: true,
                        observeParents: true,
                        freeMode: true,
                        watchSlidesVisibility: true,
                        watchSlidesProgress: true,
                    },
                    768: {
                        slidesPerView: 2.3,
                        spaceBetween: 18
                    },
                    991: {
                        slidesPerView: 2.5,
                        spaceBetween: 18
                    }
                }
            });

            var swiperChoose = new Swiper(".chooseSwiper", {
                modules: [Pagination],
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2.3,
                        spaceBetween: 16
                    },
                    991: {
                        slidesPerView: 3,
                        spaceBetween: 16
                    }
                }
            });

            $('.swiper-slide-more').click(function () {
                mySwiperPro.updateSlides();
                $('.swiper-slide-custom').css('width', 'auto');
            })

            let dvalue = mySwiper.activeIndex;

            if(mySwiper.slides.length === 9){
                $('.info-step').addClass('d-none');
                $('#step-content-'+(dvalue - 2)).removeClass('d-none');
            }
            else {
                $('.info-step').addClass('d-none');
                $('#step-content-'+(dvalue-1)).removeClass('d-none');
            }
            // console.log(dvalue, mySwiper.slides.length);

            $('#fee_more_year').keyup(function(event) {
                // skip for arrow keys
                if(event.which >= 37 && event.which <= 40){
                    event.preventDefault();
                }
                $(this).val(function(index, value) {
                    return value
                        .replace(/\D/g, "")
                        .replace(/([0-9])([0-9]{3})$/, '$1.$2')
                        .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                });
            });

            // $('#phone').on('keyup',(function (event) {
            //     let numbers = this.value.replace(/\D/g, '');
            //     this.value = '';
            //     for (var i = 0; i < numbers.length; i++) {
            //         this.value +=  numbers[i];
            //     }
            // }));

            $('#birthday').on('keyup',(function (e) {
                let key = e.which;
                // console.log(key);

                if (!(key >= 48 && key <= 57)) $(this).val($(this).val().substr(0, $(this).val().length - 1));
                var value = $(this).val();

                if (value.length === 2 || value.length === 5) $(this).val($(this).val() + '/');
            }));

            mySwiper.on('slideChange', function (e) {
                let dvalue = mySwiper.activeIndex;

                // console.log(dvalue);
                if(mySwiper.slides.length === 9){
                    $('.info-step').addClass('d-none');
                    $('#step-content-'+(dvalue - 2)).removeClass('d-none');
                    if (dvalue === 6) {
                        $('#step-content-'+(dvalue - 5)).removeClass('d-none');
                    }
                    if (dvalue === 2) {
                        $('#step-content-'+(dvalue +1)).removeClass('d-none');
                    }
                }
                else {
                    $('.info-step').addClass('d-none');
                    $('#step-content-'+ (dvalue-1)).removeClass('d-none');
                    if (dvalue === 1) {
                        $('#step-content-'+(dvalue + 2)).removeClass('d-none');
                    }
                    if (dvalue === 5) {
                        $('#step-content-'+(dvalue - 4)).removeClass('d-none');
                    }
                }
            });

            $('.btn-view-chart').click( function () {
                checkDataChart(20)
            })

            async function checkDataChart(year) {
                localStorage.setItem('dataChartStorage', null);

                setTimeout( function () {
                    if (JSON.parse(localStorage.getItem('dataChartStorage')) === null){
                        // console.log('check lại');
                        checkDataChart(year);
                    }
                    else {
                        let dataChart  =  JSON.parse(localStorage.getItem('dataChartStorage'));
                        let lai_suat = $("input[name='lai_suat']:checked").val();

                        let dataClone = {
                            'label': dataChart['label'],
                            '6': dataChart['6'],
                            '4.5': dataChart['4.5'],
                            'pav': dataChart['pav'],
                            'ap': dataChart['ap'],
                        }

                        _renderChart(dataClone, lai_suat, 'chartTool', year, true);
                    }
                }, 1000);
            }

            $("input[name='fee_more_year']").on('focusout', async function () {
                let currentYear = parseInt($('.year-btn').text());
                await checkDataChart(currentYear);
            })

            $('.chartview-year').click( async function () {

                localStorage.removeItem('dataResponseIllustration');
                localStorage.removeItem('dataChartStorage');
                let year = $(this).attr('data-value');
                await checkDataChart(year);
            })

            $('input[type=radio][name=lai_suat]').change(function() {
                let laiSuat = this.value;
                let currentYear = $('.year-btn').text();
                let dataChart  =  JSON.parse(localStorage.getItem('dataChartStorage'));

                let dataClone = {
                    'label': dataChart['label'],
                    '6': dataChart['6'],
                    '4': dataChart['4.5'],
                    '4.5': dataChart['4.5'],
                    'pav': dataChart['pav'],
                    'ap': dataChart['ap'],
                }

                _renderChart(dataClone, laiSuat, 'chartTool', currentYear, true);

            });

            function _renderChart(data, lai_suat, elementId, year, reset = false) {
                var ctx = $('#'+elementId);
                if (reset){
                    let parent = $('.chart-view');
                    ctx.remove();
                    parent.append('<canvas style="width:100%; height: 100%" class="chart-tool" id="'+elementId+'"><canvas>');

                    ctx = document.querySelector('#'+elementId);
                }
                // console.log(data);

                let currentProduct = $('.currentProduct').text();
                if (currentProduct === 'PLI') return;
                let config = {
                    type: 'bar',
                    options: {
                        locale: 'de-DE',
                        plugins: {
                            title: {
                                display: false,
                                text: 'Minh Hoạ Giá Trị Tài Khoản Hợp Đồng'
                            },
                            legend: {
                                display: true,
                                position: 'bottom',
                                align: "start",

                                labels: {
                                    boxWidth: window.innerWidth > 500 ? 15 : 8,
                                    font: {
                                        size: window.innerWidth > 500 ? 14 : 10
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        // console.log(context);
                                        return [ new Intl.NumberFormat('de-DE').format(context.parsed.y)+ ' đ'];
                                    }
                                }
                            },
                        },
                        responsive: true,
                        scales: {
                            x: {
                                grid: {
                                    display: false,
                                }
                            },
                            y: {
                                grid: {
                                    display: false,
                                },
                                beginAtZero: true,
                                ticks: {
                                    callback: function(label, index, labels) {
                                        return new Intl.NumberFormat('de-DE').format(label) + ' đ';
                                    }
                                },
                            }
                        }
                    },
                    data: {
                        labels: [],
                        datasets: []
                    }
                };
                let arr = [];

                if (parseInt(year) === 5){
                    arr = [5];
                    config.data.labels = ['Năm thứ 5'];
                }

                if (parseInt(year) === 10){
                    arr = [5, 10];
                    config.data.labels = ['Năm thứ 5', 'Năm thứ 10'];
                }

                if (parseInt(year) === 15){
                    arr = [5, 10, 15];
                    config.data.labels = ['Năm thứ 5','Năm thứ 10','Năm thứ 15'];
                }

                if (parseInt(year) === 20){
                    arr = [5, 10, 15, 20];
                    config.data.labels = ['Năm thứ 5','Năm thứ 10','Năm thứ 15','Năm thứ 20'];
                }

                if (parseInt(year) === 25){
                    arr = [5, 10, 15, 20, 25];
                    config.data.labels = ['Năm thứ 5','Năm thứ 10','Năm thứ 15','Năm thứ 20','Năm thứ 25'];
                }

                let temps  = [
                    {
                        label: 'Tổng phí dự kiến đóng',
                        backgroundColor: '#e9e6dfff',
                        data: [],
                    }

                ];
                if (currentProduct === 'ULP5'){
                    temps.push({
                        label: 'Giá trị hợp đồng theo tỷ suất cam kết',
                        backgroundColor: '#ffc000ff',
                        data: [],
                    },{
                        label: 'Giá trị hợp đồng theo tỷ suất bạn lựa chọn',
                        backgroundColor: '#ed7d31ff',
                        data: [],
                    })
                }
                else {
                    temps.push({
                        label: 'Giá trị quỹ hợp đồng theo tỷ suất bạn lựa chọn',
                        backgroundColor: '#ed7d31ff',
                        data: [],
                    })
                }

                Object.keys(temps).forEach(key => {
                    Object.keys(arr).forEach(k => {
                        if (temps[key].label === 'Tổng phí dự kiến đóng'){
                            let temp = 0;
                            for (let i = 0; i < arr[k]; i++) {
                                temp += parseInt(data['ap'][i]);
                            }
                            temps[key]['data'].push( temp)
                        }if (temps[key].label === 'Giá trị hợp đồng theo tỷ suất cam kết'){
                            temps[key]['data'].push( data['pav'][arr[k] - 1])
                        }if (temps[key].label === 'Giá trị hợp đồng theo tỷ suất bạn lựa chọn' || temps[key].label === 'Giá trị quỹ hợp đồng theo tỷ suất bạn lựa chọn'){
                            temps[key]['data'].push( data[lai_suat][arr[k] - 1])
                        }
                    })
                });

                config.data.datasets = temps;

                // console.log(config);

                new Chart(ctx, config);
            }

            $('.province .custom-option').on('click', function (e) {
                e.preventDefault();
                if ($(this).attr('data-value') === undefined)
                    return false;

                let data = {province : $(this).attr('data-value')};
                // console.log(data);
                $.ajax({
                    type:'POST',
                    url: '/api/get-district-by-province',
                    dataType : "json",
                    contentType: "application/json; charset=utf-8",
                    data : JSON.stringify(data),
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (response) => {
                        if (response.status === 'success'){
                            let options = '<span class="custom-option selected label">Quận/Huyện *</span>';
                            let optionsList = '<option value="">Tỉnh/Thành phố</option>';

                            if (Object.keys(response.data.district).length > 0){
                                $.each( response.data.district, function( key, value ) {
                                    options += `<span x-on:click="district='${value.id}'" class="custom-option" data-value="${value.id}">${value.name}</span>`;
                                    optionsList += `<option value="${value.id}">${value.name}</option>`;
                                });

                                $('.district .custom-options').html('').append(options);
                                $('.district .swap-span span').text('Quận/Huyện *');
                                $('.district .sl-district').html('').append(optionsList);
                                refesh();
                            }
                            else {
                                let options = '<span class="custom-option selected label">Quận/Huyện *</span>';
                                let optionsList = '<option value="">Quận/Huyện *</option>';

                                $('.district .custom-options').html('').append(options);
                                $('.district .swap-span span').text('Quận/Huyện *');
                                $('.district .sl-district').html('').append(optionsList);
                                refesh();
                            }

                        }
                        else {
                            alert(response.message)
                        }
                    },
                    error: function(response){
                        alert(response.message)
                    }
                });
            })

            function refesh() {
                for (const option of document.querySelectorAll(".district .custom-option")) {
                    option.addEventListener('click', function() {
                        if (!this.classList.contains('selected')) {
                            this.parentNode.querySelector('.custom-option.selected').classList.remove('selected');
                            this.classList.add('selected');
                            var el = this.closest('.select').querySelector('.select__trigger span');

                            el.textContent = this.textContent;
                            el.classList.remove('first');
                            el.classList.add('yes');

                            // console.log($(this).attr('data-value'));
                            $(this).closest('.select-wrapper').find('option').removeAttr('selected');
                            $(this).closest('.select-wrapper').find('option[value="'+$(this).attr('data-value')+'"]').attr('selected', 'selected')
                        }
                    })
                }
            }

            $("#feedback-recaptcha-bmh .g-recaptcha-response").attr('x-model','gg_captcha');

            flatpickr(".datetime-picker-cus", {
                enableTime: false,
                time_24hr: true,
                dateFormat: "d/m/Y",
                disableMobile: "true",
                icons: false,
                locale: Vietnamese,
                allowInput: true,
            });

        });

    }
}

$(() => {
    new Tool();
});
