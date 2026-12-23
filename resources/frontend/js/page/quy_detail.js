import jQuery from "jquery";
window.$ = jQuery;

import Chart from 'chart.js/auto';
// import zoomPlugin from "chartjs-plugin-zoom";
// Chart.register(zoomPlugin);

import Swiper, { Navigation, Pagination } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

class quy_detail {
    constructor() {
        this._init();
    }

    _init() {
        var dataTemp = [];

        $(document).ready(function () {
            let fromDate = $('input[name="dateFrom"]').val();
            let toDate = $('input[name="dateTo"]').val();
            let dataList = $("input[name='quy_value']:checked").serializeArray();

            let dataRequest = {
                'dataFrom': fromDate,
                'dataTo' : toDate,
                'listQuy' : dataList
            };

            $(".arrow-custom").click(function () {
                $(this).closest('div').find('input').click();
            })

            _getDataQuy(dataRequest);

            $('.collapse-custom').click(function () { //nút rút gọn bên trái
                $('.box-chart').toggleClass('rut-gon');
                let dataList = $('input[name="quy_value"]:checked').serializeArray();

                let dataChart = {
                    label : dataTemp.label,
                    data: []
                }
                if (dataList.length > 0){
                    $.each( dataList, function( key, val ) {
                        if (typeof dataTemp["data"][val['value']] !== 'undefined') {
                            dataChart['data'].push(dataTemp["data"][val['value']]);
                        }
                    });
                }
                else {
                    dataChart['data'] = [];
                }

                let method = $(".icon-method-view.active").attr('data-value');

                if (method === 'chart')
                    _renderChart(dataChart, 'chartView', true)
                else
                    _renderTable(dataChart);

            })

            $("input[name='choose_all']").change(function() {// nút check chọn tất cả
                if(this.checked) {
                    $("input[name='quy_value']").each(function( index ) {
                        if(!$(this).is(":checked")) {
                            $(this).click()
                        }
                    });
                }
                else {
                    $("input[name='quy_value']").each(function( index ) {
                        if($(this).is(":checked")) {
                            $(this).click()
                        }
                    });
                }
                let dataList = $('input[name="quy_value"]:checked').serializeArray();

                let dataChart = {
                    label : dataTemp.label,
                    data: []
                }
                if (dataList.length > 0){
                    $.each( dataList, function( key, val ) {
                        if (typeof dataTemp["data"][val['value']] !== 'undefined') {
                            dataChart['data'].push(dataTemp["data"][val['value']]);
                        }
                    });
                }
                else {
                    dataChart['data'] = [];
                }

                let method = $(".icon-method-view.active").attr('data-value');

                if (method === 'chart')
                    _renderChart(dataChart, 'chartView', true)
                else
                    _renderTable(dataChart);

            });

            $("input[name='quy_value']").change(function() { //checkbox chọn từng quỹ
                let dataList = $('input[name="quy_value"]:checked').serializeArray();
                let total = $('.swap-chart').attr('data-count');

                let dataChart = {
                    label : dataTemp.label,
                    data: []
                }

                if (dataList.length > 0){
                    $.each( dataList, function( key, val ) {
                        if (typeof dataTemp["data"][val['value']] !== 'undefined') {
                            dataChart['data'].push(dataTemp["data"][val['value']]);
                        }
                    });

                    if (dataList.length === parseInt(total)){
                        $('#choose-all').prop('checked', true);
                    }
                    else
                        $('#choose-all').prop('checked', false);
                }
                else {
                    dataChart['data'] = [];
                }

                let method = $(".icon-method-view.active").attr('data-value');

                if (method === 'chart')
                    _renderChart(dataChart, 'chartView', true)
                else
                    _renderTable(dataChart);
            });

            $('.icon-method-view').click(function () { //nút đổi kiểu xem chart/table
                if (!$(this).hasClass('active')){
                    $('.icon-method-view').removeClass('active');
                    $(this).addClass('active');

                    let dataList = $('input[name="quy_value"]:checked').serializeArray();

                    // console.log(dataTemp);
                    let dataChart = {
                        label : dataTemp.label,
                        data: []
                    }
                    if (dataList.length > 0){
                        $.each( dataList, function( key, val ) {
                            if (typeof dataTemp["data"][val['value']] !== 'undefined') {
                                dataChart['data'].push(dataTemp["data"][val['value']]);
                            }
                        });
                    }
                    else {
                        dataChart['data'] = [];
                    }

                    if ($(this).attr('data-value') === 'chart'){
                        $('.label-chart').removeClass('d-none');
                        let ctx = document.querySelector('#tableData');
                        ctx.remove();

                        $('.swap-chart').append('<canvas id="chartView"><canvas>');

                        _renderChart(dataChart, 'chartView', true)
                    }
                    else {
                        $('.label-chart').addClass('d-none');
                        _renderTable(dataChart)
                    }

                }
            })

            _scrollTable();

            $('input[name="dateFrom"]').change(function() {
                let dataQuy = $("input[name='quy_value']:checked").serializeArray();
                let toDate = $('input[name="dateTo"]').val();

                let dataRequest = {
                    'dataFrom': $(this).val(),
                    'dataTo' : toDate,
                    'listQuy' : dataQuy
                };

                _getDataQuy(dataRequest, true);
            });

            $('input[name="dateTo"]').change(function() {
                let dataQuy = $("input[name='quy_value']:checked").serializeArray();
                let fromDate = $('input[name="dateFrom"]').val();

                let dataRequest = {
                    'dataFrom': fromDate,
                    'dataTo' : $(this).val(),
                    'listQuy' : dataQuy
                };

                _getDataQuy(dataRequest, true);
            });

            new Swiper(".slide-bao-cao", {
                modules: [Navigation, Pagination],
                slidesPerView: 1,
                spaceBetween: 10,
                autoHeight: true,
                loop: false,
                pagination: {
                    el: ".swiper-pagination-add-on-product",
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 15,
                        autoHeight: false,
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 14,
                        autoHeight: true,
                        pagination: {
                            el: ".swiper-pagination-add-on-product",
                            clickable: true,
                        },
                    }
                },
            });


        });

        function _renderChart(data, elementId, reset = false) {
            var ctx = $('#'+elementId);
            if (reset){
                let parent = $('.swap-chart');
                ctx.remove();

                let ctx2 = document.querySelector('#tableData');
                if (ctx2 !== null)
                    ctx2.remove();

                parent.append('<canvas id="'+elementId+'"><canvas>');

                ctx = document.querySelector('#'+elementId);
            }

            let config = {
                type: 'line',
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        labels: {
                            fontColor: "#717A97",
                            fontSize: 16
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value, index, values) {
                                    return new Intl.NumberFormat('de-DE').format(value);
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        },
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    // console.log(context);
                                    return context.dataset.label + ': '+ new Intl.NumberFormat('de-DE').format(context.parsed.y);
                                }
                            }
                        },
                        zoom: {
                            zoom: {
                                wheel: {
                                    enabled: true
                                },
                                drag:{
                                  enabled:true
                                },
                                mode: "x",
                            },
                            pan: {
                                enabled: true,
                                mode: "x"
                            }
                        }
                    }
                }
            };

            var dataChart = [];

            $.each( data.data, function( key, value ) {
                // console.log(key, value);
                let temp = {
                    label: value[2],
                    data: value[1],
                    fill: false,
                    borderWidth: 1,
                    pointBorderWidth:1,
                    pointStrokeWidth:1,
                    pointRadius: 1,
                    pointHoverRadius: 1,
                    borderColor: value[0],
                    cubicInterpolationMode: 'monotone',
                }
                dataChart.push(temp);
            });

            config['data'] = {
                labels: data.label,
                datasets: dataChart
            };


            new Chart(ctx, config);
        }

        function _renderTable(data) {

            // console.log(data);
            let ctx = document.querySelector('#chartView');
            if (ctx !== null)
                ctx.remove();

            let ctx2 = document.querySelector('#tableData');
            if (ctx2 !== null)
                ctx2.remove();

            if (data['data'].length > 0){
                let name = $('.label-table-1').text();
                let title = "<th class=\"headcol name-main-quy first\"><p>"+ name +"</p></th>\n  ";

                let row = "";

                $.each( data['data'], function( key, val ) {
                    let temp = val[2].replace('Quỹ', "Quỹ <br>");
                    if (val[2].split(' ').length  >= 4)
                        temp = val[2];

                    title += "<th class=\"name-sub-quy\"><p>"+ temp +"</p></th>\n";
                });

                $.each( data['label'], function( key, val ) {

                    let col =
                        "<td class=\"headcol\">\n" +
                        "<p>"+val+"</p>\n" +
                        "</td>\n";

                    $.each( data['data'], function( k, v ) {
                        let temp = v[1][key];
                        if (temp === 0 || temp === '0')
                            temp = '-';

                        if (temp !== '-'){
                            temp = new Intl.NumberFormat('de-DE').format(temp);
                        }

                        col +=
                            "<td>\n" +
                            "<p>"+ temp +"</p>\n" +
                            "</td>\n";
                    });

                    row = "<tr>\n"+
                        col +
                        "</tr>" + row;

                });


                var table = "<table class=\"table table-fixed text-center\">\n" +
                    "<tbody>\n" +
                    "<tr class='first'>\n" +
                    title +
                    "</tr>\n" +
                    "<tr class=\"r-2-table\">\n" +
                    "<th class=\"headcol\"><p>Ngày</p></th>\n" +
                    "<th colspan='"+data['data'].length+"'><p>"+ $('.label-table-dv').text() +"</p></th>\n\n" +
                    "</tr>\n" +
                    row +
                    "</tbody>\n" +
                    "</table>";

                $('.swap-chart').append('<div id="tableData">'+table+'</div>');
                _scrollTable();
            }
        }

        function _scrollTable() {
            $('tbody').scroll(function(e) { //detect a scroll event on the tbody
                e.preventDefault();
                $('thead').css({"left": - $("tbody").scrollLeft(),"top": 0}); //fix the thead relative to the body scrolling
                $('thead .headcol').css({"left": 0, 'position': 'sticky'}); //fix the first cell of the header
                $('tbody .headcol').css({"left": 0, 'position': 'sticky'}); //fix the first column of tdbody
            });
        }

        function _getDataQuy(data, reset = false) {
            let iconMethod = $('.icon-method-view.active').attr('data-value');
            $.ajax({
                type:'POST',
                url: '/api/get-data-quy',
                dataType : "json",
                contentType: "application/json; charset=utf-8",
                data : JSON.stringify(data),
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: (response) => {
                    if (response.status === 'success'){
                        dataTemp = response.data;

                        if (iconMethod === 'table'){
                            $('.icon-method-view').removeClass('active');
                            $('.icon-method-view[data-value="chart"]').addClass('active');
                        }
                        // console.log(dataTemp);
                        _renderChart(dataTemp, 'chartView', reset)
                    }
                    else {
                        alert(response.message)
                    }
                },
                error: function(response){
                    alert(response.message)
                }
            });
        }
    }
}

$(() => {
    new quy_detail();
});
