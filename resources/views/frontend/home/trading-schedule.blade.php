@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/trading_schedule/css/trading_schedule.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/trading_schedule/css/jquery.bootstrap.year.calendar.min.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-home/datepicker.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/openendeddetail.css" />
@endsection

@section('js')
<script src="/dfvn/themes/dfvn/js/vendor/popper.min.js?v=2.9.1"></script>
<script src="/dfvn/themes/dfvn/js/vendor/bootstrap.min.js?v=4.5.2"></script>
<script src="/dfvn/modules/trading_schedule/js/jquery.bootstrap.year.calendar.js?v=8.7.10"></script>
<script src="/dfvn/modules/trading_schedule/js/trading_schedule.js?v=8.7.10"></script>
<script src="/dfvn/core/assets/vendor/jquery/jquery.min.js?v=3.6.0"></script>  
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/investor-relations/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content3bb82ea7-d01b-4e58-9788-8db82ba2bfef">
                                            <h2>{{ __('trading-schedule.block_header') }}</h2>
                                            <div class="content">
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content1bc00805-6037-492e-9d32-5aab7b45c2c1">
                                            <div class="content">
                                                <div>
                                                    <div class="trading-schedule">
                                                        <div class="performance chart-info" style="margin: 18px 0">
                                                            <div class="trading_schedule-file">
                                                                <div class="title title-form">
                                                                </div>
                                                            </div>
                                                            <div class="schedule-header">
                                                                <button class="dfvn active" onclick="loadCalendar(this, 0);">{{ __('trading-schedule.button_dfvn_active') }}</button>
                                                                <button class="dfvn" onclick="loadCalendar(this, 1);">{{ __('trading-schedule.button_dfvn') }}</button>
                                                            </div>
                                                            <div class="schedule-note-1">
                                                                <div class="schedule-note">
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-working.png"><span class="schedule-note-text">{{ __('trading-schedule.note_working_day') }}</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-nonworking.png"><span class="schedule-note-text">{{ __('trading-schedule.note_nonworking_day') }}</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-holiday.png"><span class="schedule-note-text">{{ __('trading-schedule.note_holiday') }}</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-today.png">&nbsp;{{ __('trading-schedule.note_today') }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="container-custom">
                                                                <div class="calendar" id="dfvn-caf">
                                                                    <div class="jqyc">
                                                                        <div class="jqyc-year-chooser border-top border-bottom row align-items-center" data-current-year="2025">
                                                                        </div>
                                                                        <div class="jqyc-months mt-4 row">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!--</div>-->
                                                            <script>
                                                                var loadCalendar;
                                                                var markup, holiday, nonworkingday;
                                                                holiday = nonworkingday = [];
                                                                if (markup === undefined) {
                                                                    markup = [];
                                                                }
                                                                markup.push([
                                                                    ["\ufeffDate", "Type", "Description"],
                                                                    ["1\/1\/2019", "Holiday", "T\u1ebft T\u00e2y"],
                                                                    ["4\/2\/2019", "Holiday", ""],
                                                                    ["5\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["6\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["7\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["8\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["9\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["14\/04\/2019", "Holiday", ""],
                                                                    ["30\/04\/2019", "Holiday", "Ng\u00e0y \u0110\u1ed9c L\u1eadp"],
                                                                    ["1\/5\/2019", "Holiday", ""],
                                                                    ["2\/9\/2019", "Holiday", "Qu\u1ed1c Kh\u00e1nh Vi\u1ec7t Nam"],
                                                                    ["1\/1\/2020", "Holiday", ""],
                                                                    ["24\/01\/2020", "Holiday", ""],
                                                                    ["25\/01\/2020", "Holiday", ""],
                                                                    ["26\/01\/2020", "Holiday", ""],
                                                                    ["27\/01\/2020", "Holiday", ""],
                                                                    ["28\/01\/2020", "Holiday", ""],
                                                                    ["29\/01\/2020", "Holiday", ""],
                                                                    ["30\/01\/2020", "Holiday", ""],
                                                                    ["2\/4\/2020", "Holiday", ""],
                                                                    ["30\/04\/2020", "Holiday", ""],
                                                                    ["1\/5\/2020", "Holiday", ""],
                                                                    ["2\/9\/2020", "Holiday", ""],
                                                                    ["5\/1\/2019", "Non-working", ""],
                                                                    ["6\/1\/2019", "Non-working", ""],
                                                                    ["12\/1\/2019", "Non-working", ""],
                                                                    ["13\/01\/2019", "Non-working", ""],
                                                                    ["19\/01\/2019", "Non-working", ""],
                                                                    ["20\/01\/2019", "Non-working", ""],
                                                                    ["26\/01\/2019", "Non-working", ""],
                                                                    ["27\/01\/2019", "Non-working", ""],
                                                                    ["2\/2\/2019", "Non-working", ""],
                                                                    ["3\/2\/2019", "Non-working", ""],
                                                                    ["10\/2\/2019", "Non-working", ""],
                                                                    ["16\/02\/2019", "Non-working", ""],
                                                                    ["17\/02\/2019", "Non-working", ""],
                                                                    ["23\/02\/2019", "Non-working", ""],
                                                                    ["24\/02\/2019", "Non-working", ""],
                                                                    ["2\/3\/2019", "Non-working", ""],
                                                                    ["3\/3\/2019", "Non-working", ""],
                                                                    ["9\/3\/2019", "Non-working", ""],
                                                                    ["10\/3\/2019", "Non-working", ""],
                                                                    ["16\/03\/2019", "Non-working", ""],
                                                                    ["17\/03\/2019", "Non-working", ""],
                                                                    ["23\/03\/2019", "Non-working", ""],
                                                                    ["24\/03\/2019", "Non-working", ""],
                                                                    ["30\/03\/2019", "Non-working", ""],
                                                                    ["31\/03\/2019", "Non-working", ""],
                                                                    ["6\/4\/2019", "Non-working", ""],
                                                                    ["7\/4\/2019", "Non-working", ""],
                                                                    ["13\/04\/2019", "Non-working", ""],
                                                                    ["20\/04\/2019", "Non-working", ""],
                                                                    ["21\/04\/2019", "Non-working", ""],
                                                                    ["27\/04\/2019", "Non-working", ""],
                                                                    ["28\/04\/2019", "Non-working", ""],
                                                                    ["4\/5\/2019", "Non-working", ""],
                                                                    ["5\/5\/2019", "Non-working", ""],
                                                                    ["11\/5\/2019", "Non-working", ""],
                                                                    ["12\/5\/2019", "Non-working", ""],
                                                                    ["18\/05\/2019", "Non-working", ""],
                                                                    ["19\/05\/2019", "Non-working", ""],
                                                                    ["25\/05\/2019", "Non-working", ""],
                                                                    ["26\/05\/2019", "Non-working", ""],
                                                                    ["1\/6\/2019", "Non-working", ""],
                                                                    ["2\/6\/2019", "Non-working", ""],
                                                                    ["8\/6\/2019", "Non-working", ""],
                                                                    ["9\/6\/2019", "Non-working", ""],
                                                                    ["15\/06\/2019", "Non-working", ""],
                                                                    ["16\/06\/2019", "Non-working", ""],
                                                                    ["22\/06\/2019", "Non-working", ""],
                                                                    ["23\/06\/2019", "Non-working", ""],
                                                                    ["29\/06\/2019", "Non-working", ""],
                                                                    ["30\/06\/2019", "Non-working", ""],
                                                                    ["6\/7\/2019", "Non-working", ""],
                                                                    ["7\/7\/2019", "Non-working", ""],
                                                                    ["13\/07\/2019", "Non-working", ""],
                                                                    ["14\/07\/2019", "Non-working", ""],
                                                                    ["20\/07\/2019", "Non-working", ""],
                                                                    ["21\/07\/2019", "Non-working", ""],
                                                                    ["27\/07\/2019", "Non-working", ""],
                                                                    ["28\/07\/2019", "Non-working", ""],
                                                                    ["3\/8\/2019", "Non-working", ""],
                                                                    ["4\/8\/2019", "Non-working", ""],
                                                                    ["10\/8\/2019", "Non-working", ""],
                                                                    ["11\/8\/2019", "Non-working", ""],
                                                                    ["17\/08\/2019", "Non-working", ""],
                                                                    ["18\/08\/2019", "Non-working", ""],
                                                                    ["24\/08\/2019", "Non-working", ""],
                                                                    ["25\/08\/2019", "Non-working", ""],
                                                                    ["31\/08\/2019", "Non-working", ""],
                                                                    ["1\/9\/2019", "Non-working", ""],
                                                                    ["7\/9\/2019", "Non-working", ""],
                                                                    ["8\/9\/2019", "Non-working", ""],
                                                                    ["14\/09\/2019", "Non-working", ""],
                                                                    ["15\/09\/2019", "Non-working", ""],
                                                                    ["21\/09\/2019", "Non-working", ""],
                                                                    ["22\/09\/2019", "Non-working", ""],
                                                                    ["28\/09\/2019", "Non-working", ""],
                                                                    ["29\/09\/2019", "Non-working", ""],
                                                                    ["5\/10\/2019", "Non-working", ""],
                                                                    ["6\/10\/2019", "Non-working", ""],
                                                                    ["12\/10\/2019", "Non-working", ""],
                                                                    ["13\/10\/2019", "Non-working", ""],
                                                                    ["19\/10\/2019", "Non-working", ""],
                                                                    ["20\/10\/2019", "Non-working", ""],
                                                                    ["26\/10\/2019", "Non-working", ""],
                                                                    ["27\/10\/2019", "Non-working", ""],
                                                                    ["2\/11\/2019", "Non-working", ""],
                                                                    ["3\/11\/2019", "Non-working", ""],
                                                                    ["9\/11\/2019", "Non-working", ""],
                                                                    ["10\/11\/2019", "Non-working", ""],
                                                                    ["16\/11\/2019", "Non-working", ""],
                                                                    ["17\/11\/2019", "Non-working", ""],
                                                                    ["23\/11\/2019", "Non-working", ""],
                                                                    ["24\/11\/2019", "Non-working", ""],
                                                                    ["30\/11\/2019", "Non-working", ""],
                                                                    ["1\/12\/2019", "Non-working", ""],
                                                                    ["7\/12\/2019", "Non-working", ""],
                                                                    ["8\/12\/2019", "Non-working", ""],
                                                                    ["14\/12\/2019", "Non-working", ""],
                                                                    ["15\/12\/2019", "Non-working", ""],
                                                                    ["21\/12\/2019", "Non-working", ""],
                                                                    ["22\/12\/2019", "Non-working", ""],
                                                                    ["28\/12\/2019", "Non-working", ""],
                                                                    ["29\/12\/2019", "Non-working", ""],
                                                                    ["4\/1\/2020", "Non-working", ""],
                                                                    ["5\/1\/2020", "Non-working", ""],
                                                                    ["11\/1\/2020", "Non-working", ""],
                                                                    ["12\/1\/2020", "Non-working", ""],
                                                                    ["18\/01\/2020", "Non-working", ""],
                                                                    ["19\/01\/2020", "Non-working", ""],
                                                                    ["1\/2\/2020", "Non-working", ""],
                                                                    ["2\/2\/2020", "Non-working", ""],
                                                                    ["8\/2\/2020", "Non-working", ""],
                                                                    ["9\/2\/2020", "Non-working", ""],
                                                                    ["15\/02\/2020", "Non-working", ""],
                                                                    ["16\/02\/2020", "Non-working", ""],
                                                                    ["22\/02\/2020", "Non-working", ""],
                                                                    ["23\/02\/2020", "Non-working", ""],
                                                                    ["29\/02\/2020", "Non-working", ""],
                                                                    ["1\/3\/2020", "Non-working", ""],
                                                                    ["7\/3\/2020", "Non-working", ""],
                                                                    ["8\/3\/2020", "Non-working", ""],
                                                                    ["14\/03\/2020", "Non-working", ""],
                                                                    ["15\/03\/2020", "Non-working", ""],
                                                                    ["21\/03\/2020", "Non-working", ""],
                                                                    ["22\/03\/2020", "Non-working", ""],
                                                                    ["28\/03\/2020", "Non-working", ""],
                                                                    ["29\/03\/2020", "Non-working", ""],
                                                                    ["4\/4\/2020", "Non-working", ""],
                                                                    ["5\/4\/2020", "Non-working", ""],
                                                                    ["11\/4\/2020", "Non-working", ""],
                                                                    ["12\/4\/2020", "Non-working", ""],
                                                                    ["18\/04\/2020", "Non-working", ""],
                                                                    ["19\/04\/2020", "Non-working", ""],
                                                                    ["25\/04\/2020", "Non-working", ""],
                                                                    ["26\/04\/2020", "Non-working", ""],
                                                                    ["2\/5\/2020", "Non-working", ""],
                                                                    ["3\/5\/2020", "Non-working", ""],
                                                                    ["9\/5\/2020", "Non-working", ""],
                                                                    ["10\/5\/2020", "Non-working", ""],
                                                                    ["16\/05\/2020", "Non-working", ""],
                                                                    ["17\/05\/2020", "Non-working", ""],
                                                                    ["23\/05\/2020", "Non-working", ""],
                                                                    ["24\/05\/2020", "Non-working", ""],
                                                                    ["30\/05\/2020", "Non-working", ""],
                                                                    ["31\/05\/2020", "Non-working", ""],
                                                                    ["6\/6\/2020", "Non-working", ""],
                                                                    ["7\/6\/2020", "Non-working", ""],
                                                                    ["13\/06\/2020", "Non-working", ""],
                                                                    ["14\/06\/2020", "Non-working", ""],
                                                                    ["20\/06\/2020", "Non-working", ""],
                                                                    ["21\/06\/2020", "Non-working", ""],
                                                                    ["27\/06\/2020", "Non-working", ""],
                                                                    ["28\/06\/2020", "Non-working", ""],
                                                                    ["4\/7\/2020", "Non-working", ""],
                                                                    ["5\/7\/2020", "Non-working", ""],
                                                                    ["11\/7\/2020", "Non-working", ""],
                                                                    ["12\/7\/2020", "Non-working", ""],
                                                                    ["18\/07\/2020", "Non-working", ""],
                                                                    ["19\/07\/2020", "Non-working", ""],
                                                                    ["25\/07\/2020", "Non-working", ""],
                                                                    ["26\/07\/2020", "Non-working", ""],
                                                                    ["1\/8\/2020", "Non-working", ""],
                                                                    ["2\/8\/2020", "Non-working", ""],
                                                                    ["8\/8\/2020", "Non-working", ""],
                                                                    ["9\/8\/2020", "Non-working", ""],
                                                                    ["15\/08\/2020", "Non-working", ""],
                                                                    ["16\/08\/2020", "Non-working", ""],
                                                                    ["22\/08\/2020", "Non-working", ""],
                                                                    ["23\/08\/2020", "Non-working", ""],
                                                                    ["29\/08\/2020", "Non-working", ""],
                                                                    ["30\/08\/2020", "Non-working", ""],
                                                                    ["5\/9\/2020", "Non-working", ""],
                                                                    ["6\/9\/2020", "Non-working", ""],
                                                                    ["12\/9\/2020", "Non-working", ""],
                                                                    ["13\/09\/2020", "Non-working", ""],
                                                                    ["19\/09\/2020", "Non-working", ""],
                                                                    ["20\/09\/2020", "Non-working", ""],
                                                                    ["26\/09\/2020", "Non-working", ""],
                                                                    ["27\/09\/2020", "Non-working", ""],
                                                                    ["3\/10\/2020", "Non-working", ""],
                                                                    ["4\/10\/2020", "Non-working", ""],
                                                                    ["10\/10\/2020", "Non-working", ""],
                                                                    ["11\/10\/2020", "Non-working", ""],
                                                                    ["17\/10\/2020", "Non-working", ""],
                                                                    ["18\/10\/2020", "Non-working", ""],
                                                                    ["24\/10\/2020", "Non-working", ""],
                                                                    ["25\/10\/2020", "Non-working", ""],
                                                                    ["31\/10\/2020", "Non-working", ""],
                                                                    ["1\/11\/2020", "Non-working", ""],
                                                                    ["7\/11\/2020", "Non-working", ""],
                                                                    ["8\/11\/2020", "Non-working", ""],
                                                                    ["14\/11\/2020", "Non-working", ""],
                                                                    ["15\/11\/2020", "Non-working", ""],
                                                                    ["21\/11\/2020", "Non-working", ""],
                                                                    ["22\/11\/2020", "Non-working", ""],
                                                                    ["28\/11\/2020", "Non-working", ""],
                                                                    ["29\/11\/2020", "Non-working", ""],
                                                                    ["5\/12\/2020", "Non-working", ""],
                                                                    ["6\/12\/2020", "Non-working", ""],
                                                                    ["12\/12\/2020", "Non-working", ""],
                                                                    ["13\/12\/2020", "Non-working", ""],
                                                                    ["19\/12\/2020", "Non-working", ""],
                                                                    ["20\/12\/2020", "Non-working", ""],
                                                                    ["26\/12\/2020", "Non-working", ""],
                                                                    ["27\/12\/2020", "Non-working", ""]
                                                                ]);
                                                                function loadCalendarFromMarkup(mark) {
                                                                    //console.log(mark)
                                                                    holiday = [];
                                                                    nonworkingday = [];
                                                                    description = [];
                                                                    //markup = markup.splice(1);
                                                                    mark.forEach(function(r, i) {
                                                                        //console.log(r,i)
                                                                        if (i === 0)
                                                                            return;
                                                                        var data = [];
                                                                        var date = r[0].split("/");
                                                                        date.forEach(function(val) {
                                                                            data.push(parseInt(val));
                                                                        })
                                                                        data.push(r[1]);
                                                                        data.push(r[2]);
                                                                        //data.push(r[2]);
                                                                        if (r[1].trim() === "Holiday") {
                                                                            //  console.log("Holiday", r[1].trim())
                                                                            holiday.push(data);
                                                                        } else {
                                                                            //console.log("non", r[1].trim())
                                                                            nonworkingday.push(data);
                                                                        }
                                                                        console.log("holiday", holiday);
                                                                        console.log("nonworkingday", nonworkingday);

                                                                    })
                                                                    //console.log(holiday, nonworkingday);
                                                                }
                                                                window.onload = function() {
                                                                    loadCalendar(null, 0);
                                                                };
                                                            </script>
                                                            <div class="chart_suite-description"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="trading-schedule">
                                                        <div class="performance chart-info" style="margin: 18px 0">
                                                            <div class="trading_schedule-file">
                                                                <div class="title title-form">
                                                                </div>
                                                            </div>
                                                            <div class="schedule-header">
                                                                <button class="dfvn active" onclick="loadCalendar(this, 0);">Quỹ DFVN-CAF</button>
                                                                <button class="dfvn" onclick="loadCalendar(this, 1);">Quỹ Tương Lai</button>
                                                            </div>
                                                            <div class="schedule-note-1">
                                                                <div class="schedule-note"><!--<div class="schedule-note-item">-->
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-working.png"><span class="schedule-note-text">Ngày làm việc</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-nonworking.png"><span class="schedule-note-text">Ngày nghỉ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-holiday.png"><span class="schedule-note-text">Ngày lễ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-today.png">&nbsp;Hôm nay</div>
                                                                </div>
                                                                <div class="schedule-note"><!--<div class="schedule-note-item">-->
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-working.png"><span class="schedule-note-text">Ngày làm việc</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-nonworking.png"><span class="schedule-note-text">Ngày nghỉ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-holiday.png"><span class="schedule-note-text">Ngày lễ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-today.png">&nbsp;Hôm nay</div>
                                                                </div>
                                                                <div class="schedule-note"><!--<div class="schedule-note-item">-->
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-working.png"><span class="schedule-note-text">Ngày làm việc</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-nonworking.png"><span class="schedule-note-text">Ngày nghỉ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-holiday.png"><span class="schedule-note-text">Ngày lễ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-today.png">&nbsp;Hôm nay</div>
                                                                </div>
                                                                <div class="schedule-note"><!--<div class="schedule-note-item">-->
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-working.png"><span class="schedule-note-text">Ngày làm việc</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-nonworking.png"><span class="schedule-note-text">Ngày nghỉ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-holiday.png"><span class="schedule-note-text">Ngày lễ</span></div>
                                                                    <div class="schedule-note-item"><img src="/dfvn/themes/dfvn/images/icon-today.png">&nbsp;Hôm nay</div>
                                                                </div>
                                                            </div>
                                                            <div class="container-custom">
                                                                <div class="calendar" id="dfvn-caf"></div>
                                                            </div>
                                                            <!--</div>-->
                                                            <script>
                                                                var loadCalendar;
                                                                var markup, holiday, nonworkingday;
                                                                holiday = nonworkingday = [];
                                                                if (markup === undefined) {
                                                                    markup = [];
                                                                }
                                                                markup.push([
                                                                    ["\ufeffDate", "Type", "Description"],
                                                                    ["1\/1\/2019", "Holiday", "T\u1ebft T\u00e2y"],
                                                                    ["4\/2\/2019", "Holiday", ""],
                                                                    ["5\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["6\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["7\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["8\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["9\/2\/2019", "Holiday", "T\u1ebft Ta"],
                                                                    ["14\/04\/2019", "Holiday", ""],
                                                                    ["30\/04\/2019", "Holiday", "Ng\u00e0y \u0110\u1ed9c L\u1eadp"],
                                                                    ["1\/5\/2019", "Holiday", ""],
                                                                    ["2\/9\/2019", "Holiday", "Qu\u1ed1c Kh\u00e1nh Vi\u1ec7t Nam"],
                                                                    ["1\/1\/2020", "Holiday", ""],
                                                                    ["24\/01\/2020", "Holiday", ""],
                                                                    ["25\/01\/2020", "Holiday", ""],
                                                                    ["26\/01\/2020", "Holiday", ""],
                                                                    ["27\/01\/2020", "Holiday", ""],
                                                                    ["28\/01\/2020", "Holiday", ""],
                                                                    ["29\/01\/2020", "Holiday", ""],
                                                                    ["30\/01\/2020", "Holiday", ""],
                                                                    ["2\/4\/2020", "Holiday", ""],
                                                                    ["30\/04\/2020", "Holiday", ""],
                                                                    ["1\/5\/2020", "Holiday", ""],
                                                                    ["2\/9\/2020", "Holiday", ""],
                                                                    ["5\/1\/2019", "Non-working", ""],
                                                                    ["6\/1\/2019", "Non-working", ""],
                                                                    ["12\/1\/2019", "Non-working", ""],
                                                                    ["13\/01\/2019", "Non-working", ""],
                                                                    ["19\/01\/2019", "Non-working", ""],
                                                                    ["20\/01\/2019", "Non-working", ""],
                                                                    ["26\/01\/2019", "Non-working", ""],
                                                                    ["27\/01\/2019", "Non-working", ""],
                                                                    ["2\/2\/2019", "Non-working", ""],
                                                                    ["3\/2\/2019", "Non-working", ""],
                                                                    ["10\/2\/2019", "Non-working", ""],
                                                                    ["16\/02\/2019", "Non-working", ""],
                                                                    ["17\/02\/2019", "Non-working", ""],
                                                                    ["23\/02\/2019", "Non-working", ""],
                                                                    ["24\/02\/2019", "Non-working", ""],
                                                                    ["2\/3\/2019", "Non-working", ""],
                                                                    ["3\/3\/2019", "Non-working", ""],
                                                                    ["9\/3\/2019", "Non-working", ""],
                                                                    ["10\/3\/2019", "Non-working", ""],
                                                                    ["16\/03\/2019", "Non-working", ""],
                                                                    ["17\/03\/2019", "Non-working", ""],
                                                                    ["23\/03\/2019", "Non-working", ""],
                                                                    ["24\/03\/2019", "Non-working", ""],
                                                                    ["30\/03\/2019", "Non-working", ""],
                                                                    ["31\/03\/2019", "Non-working", ""],
                                                                    ["6\/4\/2019", "Non-working", ""],
                                                                    ["7\/4\/2019", "Non-working", ""],
                                                                    ["13\/04\/2019", "Non-working", ""],
                                                                    ["20\/04\/2019", "Non-working", ""],
                                                                    ["21\/04\/2019", "Non-working", ""],
                                                                    ["27\/04\/2019", "Non-working", ""],
                                                                    ["28\/04\/2019", "Non-working", ""],
                                                                    ["4\/5\/2019", "Non-working", ""],
                                                                    ["5\/5\/2019", "Non-working", ""],
                                                                    ["11\/5\/2019", "Non-working", ""],
                                                                    ["12\/5\/2019", "Non-working", ""],
                                                                    ["18\/05\/2019", "Non-working", ""],
                                                                    ["19\/05\/2019", "Non-working", ""],
                                                                    ["25\/05\/2019", "Non-working", ""],
                                                                    ["26\/05\/2019", "Non-working", ""],
                                                                    ["1\/6\/2019", "Non-working", ""],
                                                                    ["2\/6\/2019", "Non-working", ""],
                                                                    ["8\/6\/2019", "Non-working", ""],
                                                                    ["9\/6\/2019", "Non-working", ""],
                                                                    ["15\/06\/2019", "Non-working", ""],
                                                                    ["16\/06\/2019", "Non-working", ""],
                                                                    ["22\/06\/2019", "Non-working", ""],
                                                                    ["23\/06\/2019", "Non-working", ""],
                                                                    ["29\/06\/2019", "Non-working", ""],
                                                                    ["30\/06\/2019", "Non-working", ""],
                                                                    ["6\/7\/2019", "Non-working", ""],
                                                                    ["7\/7\/2019", "Non-working", ""],
                                                                    ["13\/07\/2019", "Non-working", ""],
                                                                    ["14\/07\/2019", "Non-working", ""],
                                                                    ["20\/07\/2019", "Non-working", ""],
                                                                    ["21\/07\/2019", "Non-working", ""],
                                                                    ["27\/07\/2019", "Non-working", ""],
                                                                    ["28\/07\/2019", "Non-working", ""],
                                                                    ["3\/8\/2019", "Non-working", ""],
                                                                    ["4\/8\/2019", "Non-working", ""],
                                                                    ["10\/8\/2019", "Non-working", ""],
                                                                    ["11\/8\/2019", "Non-working", ""],
                                                                    ["17\/08\/2019", "Non-working", ""],
                                                                    ["18\/08\/2019", "Non-working", ""],
                                                                    ["24\/08\/2019", "Non-working", ""],
                                                                    ["25\/08\/2019", "Non-working", ""],
                                                                    ["31\/08\/2019", "Non-working", ""],
                                                                    ["1\/9\/2019", "Non-working", ""],
                                                                    ["7\/9\/2019", "Non-working", ""],
                                                                    ["8\/9\/2019", "Non-working", ""],
                                                                    ["14\/09\/2019", "Non-working", ""],
                                                                    ["15\/09\/2019", "Non-working", ""],
                                                                    ["21\/09\/2019", "Non-working", ""],
                                                                    ["22\/09\/2019", "Non-working", ""],
                                                                    ["28\/09\/2019", "Non-working", ""],
                                                                    ["29\/09\/2019", "Non-working", ""],
                                                                    ["5\/10\/2019", "Non-working", ""],
                                                                    ["6\/10\/2019", "Non-working", ""],
                                                                    ["12\/10\/2019", "Non-working", ""],
                                                                    ["13\/10\/2019", "Non-working", ""],
                                                                    ["19\/10\/2019", "Non-working", ""],
                                                                    ["20\/10\/2019", "Non-working", ""],
                                                                    ["26\/10\/2019", "Non-working", ""],
                                                                    ["27\/10\/2019", "Non-working", ""],
                                                                    ["2\/11\/2019", "Non-working", ""],
                                                                    ["3\/11\/2019", "Non-working", ""],
                                                                    ["9\/11\/2019", "Non-working", ""],
                                                                    ["10\/11\/2019", "Non-working", ""],
                                                                    ["16\/11\/2019", "Non-working", ""],
                                                                    ["17\/11\/2019", "Non-working", ""],
                                                                    ["23\/11\/2019", "Non-working", ""],
                                                                    ["24\/11\/2019", "Non-working", ""],
                                                                    ["30\/11\/2019", "Non-working", ""],
                                                                    ["1\/12\/2019", "Non-working", ""],
                                                                    ["7\/12\/2019", "Non-working", ""],
                                                                    ["8\/12\/2019", "Non-working", ""],
                                                                    ["14\/12\/2019", "Non-working", ""],
                                                                    ["15\/12\/2019", "Non-working", ""],
                                                                    ["21\/12\/2019", "Non-working", ""],
                                                                    ["22\/12\/2019", "Non-working", ""],
                                                                    ["28\/12\/2019", "Non-working", ""],
                                                                    ["29\/12\/2019", "Non-working", ""],
                                                                    ["4\/1\/2020", "Non-working", ""],
                                                                    ["5\/1\/2020", "Non-working", ""],
                                                                    ["11\/1\/2020", "Non-working", ""],
                                                                    ["12\/1\/2020", "Non-working", ""],
                                                                    ["18\/01\/2020", "Non-working", ""],
                                                                    ["19\/01\/2020", "Non-working", ""],
                                                                    ["1\/2\/2020", "Non-working", ""],
                                                                    ["2\/2\/2020", "Non-working", ""],
                                                                    ["8\/2\/2020", "Non-working", ""],
                                                                    ["9\/2\/2020", "Non-working", ""],
                                                                    ["15\/02\/2020", "Non-working", ""],
                                                                    ["16\/02\/2020", "Non-working", ""],
                                                                    ["22\/02\/2020", "Non-working", ""],
                                                                    ["23\/02\/2020", "Non-working", ""],
                                                                    ["29\/02\/2020", "Non-working", ""],
                                                                    ["1\/3\/2020", "Non-working", ""],
                                                                    ["7\/3\/2020", "Non-working", ""],
                                                                    ["8\/3\/2020", "Non-working", ""],
                                                                    ["14\/03\/2020", "Non-working", ""],
                                                                    ["15\/03\/2020", "Non-working", ""],
                                                                    ["21\/03\/2020", "Non-working", ""],
                                                                    ["22\/03\/2020", "Non-working", ""],
                                                                    ["28\/03\/2020", "Non-working", ""],
                                                                    ["29\/03\/2020", "Non-working", ""],
                                                                    ["4\/4\/2020", "Non-working", ""],
                                                                    ["5\/4\/2020", "Non-working", ""],
                                                                    ["11\/4\/2020", "Non-working", ""],
                                                                    ["12\/4\/2020", "Non-working", ""],
                                                                    ["18\/04\/2020", "Non-working", ""],
                                                                    ["19\/04\/2020", "Non-working", ""],
                                                                    ["25\/04\/2020", "Non-working", ""],
                                                                    ["26\/04\/2020", "Non-working", ""],
                                                                    ["2\/5\/2020", "Non-working", ""],
                                                                    ["3\/5\/2020", "Non-working", ""],
                                                                    ["9\/5\/2020", "Non-working", ""],
                                                                    ["10\/5\/2020", "Non-working", ""],
                                                                    ["16\/05\/2020", "Non-working", ""],
                                                                    ["17\/05\/2020", "Non-working", ""],
                                                                    ["23\/05\/2020", "Non-working", ""],
                                                                    ["24\/05\/2020", "Non-working", ""],
                                                                    ["30\/05\/2020", "Non-working", ""],
                                                                    ["31\/05\/2020", "Non-working", ""],
                                                                    ["6\/6\/2020", "Non-working", ""],
                                                                    ["7\/6\/2020", "Non-working", ""],
                                                                    ["13\/06\/2020", "Non-working", ""],
                                                                    ["14\/06\/2020", "Non-working", ""],
                                                                    ["20\/06\/2020", "Non-working", ""],
                                                                    ["21\/06\/2020", "Non-working", ""],
                                                                    ["27\/06\/2020", "Non-working", ""],
                                                                    ["28\/06\/2020", "Non-working", ""],
                                                                    ["4\/7\/2020", "Non-working", ""],
                                                                    ["5\/7\/2020", "Non-working", ""],
                                                                    ["11\/7\/2020", "Non-working", ""],
                                                                    ["12\/7\/2020", "Non-working", ""],
                                                                    ["18\/07\/2020", "Non-working", ""],
                                                                    ["19\/07\/2020", "Non-working", ""],
                                                                    ["25\/07\/2020", "Non-working", ""],
                                                                    ["26\/07\/2020", "Non-working", ""],
                                                                    ["1\/8\/2020", "Non-working", ""],
                                                                    ["2\/8\/2020", "Non-working", ""],
                                                                    ["8\/8\/2020", "Non-working", ""],
                                                                    ["9\/8\/2020", "Non-working", ""],
                                                                    ["15\/08\/2020", "Non-working", ""],
                                                                    ["16\/08\/2020", "Non-working", ""],
                                                                    ["22\/08\/2020", "Non-working", ""],
                                                                    ["23\/08\/2020", "Non-working", ""],
                                                                    ["29\/08\/2020", "Non-working", ""],
                                                                    ["30\/08\/2020", "Non-working", ""],
                                                                    ["5\/9\/2020", "Non-working", ""],
                                                                    ["6\/9\/2020", "Non-working", ""],
                                                                    ["12\/9\/2020", "Non-working", ""],
                                                                    ["13\/09\/2020", "Non-working", ""],
                                                                    ["19\/09\/2020", "Non-working", ""],
                                                                    ["20\/09\/2020", "Non-working", ""],
                                                                    ["26\/09\/2020", "Non-working", ""],
                                                                    ["27\/09\/2020", "Non-working", ""],
                                                                    ["3\/10\/2020", "Non-working", ""],
                                                                    ["4\/10\/2020", "Non-working", ""],
                                                                    ["10\/10\/2020", "Non-working", ""],
                                                                    ["11\/10\/2020", "Non-working", ""],
                                                                    ["17\/10\/2020", "Non-working", ""],
                                                                    ["18\/10\/2020", "Non-working", ""],
                                                                    ["24\/10\/2020", "Non-working", ""],
                                                                    ["25\/10\/2020", "Non-working", ""],
                                                                    ["31\/10\/2020", "Non-working", ""],
                                                                    ["1\/11\/2020", "Non-working", ""],
                                                                    ["7\/11\/2020", "Non-working", ""],
                                                                    ["8\/11\/2020", "Non-working", ""],
                                                                    ["14\/11\/2020", "Non-working", ""],
                                                                    ["15\/11\/2020", "Non-working", ""],
                                                                    ["21\/11\/2020", "Non-working", ""],
                                                                    ["22\/11\/2020", "Non-working", ""],
                                                                    ["28\/11\/2020", "Non-working", ""],
                                                                    ["29\/11\/2020", "Non-working", ""],
                                                                    ["5\/12\/2020", "Non-working", ""],
                                                                    ["6\/12\/2020", "Non-working", ""],
                                                                    ["12\/12\/2020", "Non-working", ""],
                                                                    ["13\/12\/2020", "Non-working", ""],
                                                                    ["19\/12\/2020", "Non-working", ""],
                                                                    ["20\/12\/2020", "Non-working", ""],
                                                                    ["26\/12\/2020", "Non-working", ""],
                                                                    ["27\/12\/2020", "Non-working", ""]
                                                                ]);
                                                                function loadCalendarFromMarkup(mark) {
                                                                    //console.log(mark)
                                                                    holiday = [];
                                                                    nonworkingday = [];
                                                                    description = [];
                                                                    //markup = markup.splice(1);
                                                                    mark.forEach(function(r, i) {
                                                                        //console.log(r,i)
                                                                        if (i === 0)
                                                                            return;
                                                                        var data = [];
                                                                        var date = r[0].split("/");
                                                                        date.forEach(function(val) {
                                                                            data.push(parseInt(val));
                                                                        })
                                                                        data.push(r[1]);
                                                                        data.push(r[2]);
                                                                        //data.push(r[2]);
                                                                        if (r[1].trim() === "Holiday") {
                                                                            //  console.log("Holiday", r[1].trim())
                                                                            holiday.push(data);
                                                                        } else {
                                                                            //console.log("non", r[1].trim())
                                                                            nonworkingday.push(data);
                                                                        }
                                                                    })
                                                                    //console.log(holiday, nonworkingday);
                                                                }
                                                                window.onload = function() {
                                                                    loadCalendar(null, 0);
                                                                };
                                                            </script>
                                                            <div class="chart_suite-description"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contenta87c2bfb-3560-4054-8f49-2925af01a824">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
