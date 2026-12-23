@if(isAdmin())
<div>{!! getSettingEdit($data['LineChart']['FundFile'],['type'=> '0']) !!}</div>
@endif
<div class="content">
    <div class="performance-flex-container">
        <div class="ds-1col clearfix">
            <div>
                <div>
                    <h4 class="performance">{{ __('home-fund-performance.title') }}</h4>
                </div>
            </div>
            <div>
                <div>
                    <div id="chart_info-7477" class="performance chart-info" style="margin: 18px 0">
                        <div class="select-wrapper">
                            <select id="chart_custom_7477" "="" onchange=" onSelectChange(this.selectedIndex,7477);">
                                @foreach ($data['LineChart']['FundFileHeader'] as $k => $item)
                                <option value="{{ $loop->index }}">{{ $item }}</option>
                                @endforeach
                            </select>

                        </div>
                        <span id="update_on7477">Update On: 11/4/2024</span>
                        <div class="row chart-unit-row">
                            <div class="col-6 col-md-4">
                                <h5>{{ __('home-fund-performance.nav_ccq') }}</h5>
                                <p id="chart-unit-17477" class="chart-unit-1">{{ __('home-fund-performance.nav_ccq_value') }}</p>
                            </div>
                            <div class="col-6 col-md-4">
                                <h5>{{ __('home-fund-performance.change_previous_period') }}</h5>
                                <p id="chart-unit-27477" class="chart-unit-2 nav-down">{{ __('home-fund-performance.change_previous_period_value') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>{{ __('home-fund-performance.change_previous_percent') }}</h5>
                                <p id="chart-unit-37477" class="chart-unit-3 arrow-down">{{ __('home-fund-performance.change_previous_percent_value') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="main-chart">
                        <br>
                        <div id="filter-row-7477">
                            <button id="btnChart">{{ __('home-fund-performance.filter_1_month') }}</button>
                            <button id="btnChart">{{ __('home-fund-performance.filter_3_months') }}</button>
                            <button id="btnChart">{{ __('home-fund-performance.filter_6_months') }}</button>
                            <button id="btnChart">{{ __('home-fund-performance.filter_ytd') }}</button>
                            <button id="btnChart">{{ __('home-fund-performance.filter_year') }}</button>
                            <button id="btnChart" class="btnChart">{{ __('home-fund-performance.filter_all') }}</button>
                        </div>
                        <div class="chart-date">
                            <div class="chart-date-start" style="padding-left:6px;">
                                <span>{{ __('home-fund-performance.date_from') }}</span>
                                <input id="inpStart-7477" type="date" style="display: none;">
                                <div class="inner-addon right-addon">
                                    <i class="glyphicon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                        </svg>
                                    </i>
                                    <input id="datePickerStart-7477" type="text" class="datetime-picker">
                                </div>
                            </div>
                            <div class="chart-date-end">
                                <span>{{ __('home-fund-performance.date_to') }}</span>
                                <input id="inpEnd-7477" type="date" style="display: none;">
                                <div class="inner-addon right-addon">
                                    <i class="glyphicon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                        </svg>
                                    </i>
                                    <input id="datePickerEnd-7477" type="text" class="datetime-picker">
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="chart_custom-file">
                        <p class="chart_suite-table-caption"></p>
                        <div style="width: 100%">
                            <div style="width: 100%; margin-left: -6%; height: 320px;" id="chart_custom-7477" onclick="">
                                <div style="text-align: left; position: relative; width: 575px; height: 320px;"><canvas width="575" height="320" style="position: absolute; width: 575px; height: 320px;"></canvas><canvas width="575" height="320" style="position: absolute; width: 575px; height: 320px;"></canvas><canvas class="dygraph-rangesel-bgcanvas" width="468" height="40" style="position: absolute; z-index: 9; top: 280px; left: 102px; width: 468px; height: 40px;"></canvas><canvas class="dygraph-rangesel-fgcanvas" width="468" height="40" style="position: absolute; z-index: 9; cursor: move; top: 280px; left: 102px; width: 468px; height: 40px;"></canvas><img class="dygraph-rangesel-zoomhandle" width="9" height="16" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAkAAAAQCAYAAADESFVDAAAAAXNSR0IArs4c6QAAAAZiS0dEANAAzwDP4Z7KegAAAAlwSFlzAAAOxAAADsQBlSsOGwAAAAd0SU1FB9sHGw0cMqdt1UwAAAAZdEVYdENvbW1lbnQAQ3JlYXRlZCB3aXRoIEdJTVBXgQ4XAAAAaElEQVQoz+3SsRFAQBCF4Z9WJM8KCDVwownl6YXsTmCUsyKGkZzcl7zkz3YLkypgAnreFmDEpHkIwVOMfpdi9CEEN2nGpFdwD03yEqDtOgCaun7sqSTDH32I1pQA2Pb9sZecAxc5r3IAb21d6878xsAAAAAASUVORK5CYII=" style="position: absolute; z-index: 10; visibility: visible; cursor: col-resize; left: 97.5px; top: 292px;" alt="chart-custom"><img class="dygraph-rangesel-zoomhandle" width="9" height="16" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAkAAAAQCAYAAADESFVDAAAAAXNSR0IArs4c6QAAAAZiS0dEANAAzwDP4Z7KegAAAAlwSFlzAAAOxAAADsQBlSsOGwAAAAd0SU1FB9sHGw0cMqdt1UwAAAAZdEVYdENvbW1lbnQAQ3JlYXRlZCB3aXRoIEdJTVBXgQ4XAAAAaElEQVQoz+3SsRFAQBCF4Z9WJM8KCDVwownl6YXsTmCUsyKGkZzcl7zkz3YLkypgAnreFmDEpHkIwVOMfpdi9CEEN2nGpFdwD03yEqDtOgCaun7sqSTDH32I1pQA2Pb9sZecAxc5r3IAb21d6878xsAAAAAASUVORK5CYII=" style="position: absolute; z-index: 10; visibility: visible; cursor: col-resize; left: 565.5px; top: 292px;" alt="chart-custom"><input type="text" class="dygraph-roller" size="2" style="display: none; top: 231px; left: 103px;">
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 216.502px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">-20%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 170.501px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">0%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 124.499px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">20%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 78.4983px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">40%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 32.4971px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">60%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 132.953px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">Jan&nbsp;2020</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 213.445px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">Jan&nbsp;2021</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 293.718px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">Jan&nbsp;2022</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 373.991px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">Jan&nbsp;2023</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 454.263px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">Jan&nbsp;2024</div>
                                    </div>
                                    <div class="dygraph-legend" style="left: 223.842px; top: 71.844px; display: none;"><br>
                                        <div class="dygraph-legend-line" style="border-bottom-color: rgb(102,0,128);"></div> <span style="color:rgb(102,0,128)">QUY DAU TU TANG TRUONG DFVN CAF</span>
                                    </div>
                                </div>
                            </div>
                            <script>
                                var charts;
                                let inpStart1, inpEnd1, datePickerStart1, datePickerEnd1;
                                inpStart1 = document.getElementById('inpStart-' + 7477);
                                inpEnd1 = document.getElementById('inpEnd-' + 7477);
                                datePickerStart1 = document.getElementById('datePickerStart-' + 7477);
                                datePickerEnd1 = document.getElementById('datePickerEnd-' + 7477);
                                if (charts === undefined) {
                                    charts = {};
                                }

                                charts[7477] = @json($data['LineChart']['DataFund']);
                                let arr1 = charts[7477];
                                for (let i = 0; i < arr1.length; ++i) {
                                    for (let j = 0; j < arr1[i].length; ++j) {
                                        if (j === 0 && i !== 0) {
                                            arr1[i][j] = parseToDate(arr1[i][j]).getTime() / 1000;
                                        }
                                    }
                                }

                                inpStart1.value = parseDate(new Date(arr1[1][0] * 1000))
                                inpEnd1.value = parseDate(new Date(arr1[arr1.length - 1][0] * 1000))
                                inpStart1.min = inpStart1.value;
                                inpStart1.max = inpEnd1.value;
                                inpEnd1.min = inpStart1.value;
                                inpEnd1.max = inpEnd1.value;

                                datePickerStart1.value = parseDateDDMMYYYY(new Date(arr1[1][0] * 1000));
                                datePickerEnd1.value= parseDateDDMMYYYY(new Date(arr1[arr1.length - 1][0] * 1000));
                                datePickerStart1.min = datePickerStart1.value;
                                datePickerStart1.max = datePickerEnd1.value;
                                datePickerEnd1.min = datePickerStart1.value;
                                datePickerEnd1.max = datePickerEnd1.value;
                                
                                function parseDate(d) {
                                    let date = d.toLocaleDateString('en-US').split('/');
                                    let c1, c2;
                                    if ( /*@cc_on!@*/ false || !!document.documentMode == true) {
                                        if (date[1].length == 3) {
                                            c1 = date[0];
                                            c2 = ("0" + date[1]);
                                            return date[2] + '-' + c1 + '-' + c2;
                                        } else {
                                            c1 = date[0];
                                            c2 = date[1];
                                            return date[2] + '-' + c1 + '-' + c2;
                                        }
                                    } else {
                                        c1 = ('0' + date[0]).slice(-2);
                                        c2 = ('0' + date[1]).slice(-2);
                                        return date[2] + '-' + c1 + '-' + c2;
                                    }
                                }

                                function parseDateDDMMYYYY(d) {
                                    let date = d.toLocaleDateString('en-US').split('/'); 
                                    let day = ('0' + date[1]).slice(-2);
                                    let month = ('0' + date[0]).slice(-2);
                                    let year = date[2];
                                    return `${day}/${month}/${year}`;
                                }
                                /**
                                 * Chuyển chuỗi 'DD/MM/YYYY' thành Date object
                                 * @param  str - ngày dạng 'DD/MM/YYYY'
                                 * @returns Date object
                                 */
                                function parseToDate(str) {
                                    if (!str) return null;

                                    let parts = str.split('/');
                                    if (parts.length !== 3) return null;

                                    let day = parseInt(parts[0], 10);
                                    let month = parseInt(parts[1], 10) - 1; // JS months 0-11
                                    let year = parseInt(parts[2], 10);

                                    return new Date(year, month, day);
                                }
                                /**
                                 * Chuyển chuỗi 'MM/DD/YYYY' thành chuỗi 'DD/MM/YYYY'
                                 * @param  str - ngày dạng 'MM/DD/YYYY'
                                 * @returns chuỗi 'DD/MM/YYYY'
                                 */
                                function formatMMDDYYYToDDMMYYYY(str) {
                                    if (!str) return null;
                                    let parts = str.split('/');
                                    if (parts.length !== 3) return str;
                                    let day = parts[1], month = parts[0], year = parts[2];
                                    day = ('0' + day).slice(-2);
                                    month = ('0' + month).slice(-2);

                                    return `${day}/${month}/${year}`;
                                }

                                function formatDDMMYYYYToMMDDYYY(str) {
                                    if (!str) return null;
                                    let parts = str.split('/');
                                    if (parts.length !== 3) return str;
                                    let day = parts[0], month = parts[1], year = parts[2];
                                    day = ('0' + day).slice(-2);
                                    month = ('0' + month).slice(-2);

                                    return `${month}/${day}/${year}`;
                                }

                                function bindDateInpDDMMYYYY(date, inp) {
                                    if (inp != null) {
                                        inp.value = parseDateDDMMYYYY(new Date(date));
                                        const fp = inp._flatpickr;
                                        if (fp != null) {
                                            fp.setDate(inp.value, true, "d/m/Y");
                                        }
                                    }
                                }

                                function filterByInp1Change() {
                                    let markup = normalizeMarkup(charts[7477], '%');
                                    buildChartViaDyGraphs('chart_custom-' + 7477, viewFundByID(markup,
                                        parseInt(document.getElementById('chart_custom_' + 7477).value) + 4, {
                                            startDate: new Date(inpStart1.value),
                                            endDate: new Date(inpEnd1.value)
                                        }), "%", markup.val);
                                    fillChk(7477);
                                }

                                document.querySelector('#datePickerStart-' + 7477).addEventListener("change", function(e) {
                                    inpStart1.value = parseDate(new Date(formatDDMMYYYYToMMDDYYY(e.target.value)));
                                    inpStart1.dispatchEvent(new Event("change"));
                                });

                                document.querySelector('#datePickerEnd-' + 7477).addEventListener("change", function(e) {
                                    inpEnd1.value = parseDate(new Date(formatDDMMYYYYToMMDDYYY(e.target.value)));
                                    inpEnd1.dispatchEvent(new Event("change"));
                                });

                                inpStart1.addEventListener('change', function() {
                                    if (inpStart1.value === '') {
                                        let d1 = new Date(inpEnd1.value);
                                        d1.setMonth(d1.getMonth() - 3);
                                        let markup = normalizeMarkup(charts[7477], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7477, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7477).value) + 4, {
                                                startDate: new Date(d1.toLocaleDateString()),
                                                endDate: new Date(inpEnd1.value)
                                            }), "%", markup.val);
                                        bindDateInp(d1, document.getElementById('inpStart-' + 7477));
                                    }
                                    if ((inpStart1.value <= inpStart1.max && inpStart1.value >= inpStart1.min) && (inpEnd1.value <= inpEnd1.max && inpEnd1.value >= inpEnd1.min) &&
                                        (inpStart1.value <= inpEnd1.value)) {
                                        let first1Date = new Date(inpStart1.value);
                                        let second1Date = new Date(inpEnd1.value);
                                        let one1Day = 24 * 60 * 60 * 1000;
                                        let diff1Days = Math.round(Math.abs((first1Date - second1Date) / one1Day));
                                        if (diff1Days < 30) {
                                            let new1Date = new Date(inpEnd1.value);
                                            new1Date.setMonth(new1Date.getMonth() - 1);
                                            inpStart1.value = parseDate(new1Date);
                                        }
                                        filterByInp1Change();
                                    } else {
                                        let markup = normalizeMarkup(charts[7477], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7477, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7477).value) + 4, filterDate({
                                                'months': 12
                                            })), "%", markup.val);
                                        let d = filterDate1({
                                            'months': 12
                                        });
                                        bindDateInp(d.startDate, document.getElementById('inpStart-' + 7477));
                                    }
                                })
                                inpEnd1.addEventListener('change', function() {
                                    if (inpEnd1.value === '') {
                                        let d1 = new Date(inpStart1.value);
                                        d1.setMonth(d1.getMonth() + 3);
                                        let markup = normalizeMarkup(charts[7477], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7477, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7477).value) + 4, {
                                                startDate: new Date(inpStart1.value),
                                                endDate: new Date(d1.toLocaleDateString())
                                            }), "%", markup.val);
                                        bindDateInp(d1, document.getElementById('inpEnd-' + 7477));
                                    }
                                    if ((inpStart1.value <= inpStart1.max && inpStart1.value >= inpStart1.min) && (inpEnd1.value <= inpEnd1.max && inpEnd1.value >= inpEnd1.min) &&
                                        (inpEnd1.value >= inpStart1.value)) {
                                        let first1Date = new Date(inpStart1.value);
                                        let second1Date = new Date(inpEnd1.value);
                                        let one1Day = 24 * 60 * 60 * 1000;
                                        let diff1Days = Math.round(Math.abs((first1Date - second1Date) / one1Day));
                                        if (diff1Days < 30) {
                                            let new1Date = new Date(inpStart1.value);
                                            new1Date.setMonth(new1Date.getMonth() + 1);
                                            inpEnd1.value = parseDate(new1Date);
                                        }
                                        filterByInp1Change();
                                    } else {
                                        let markup = normalizeMarkup(charts[7477], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7477, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7477).value) + 4, filterDate({
                                                'months': 12
                                            })), "%", markup.val);
                                        let d = filterDate1({
                                            'months': 12
                                        });
                                        bindDateInp(d.startDate, document.getElementById('inpStart-' + 7477));
                                    }
                                })
                            </script>
                        </div>
                        <div class="chart_suite-description"></div>
                    </div>
                    <!-- Checkbox compare stock company -->
                    <div class="chart-compare" id="chart-compare-7477"></div>
                </div>
            </div>
            <div>
                <div>
                    <p class="text-align-justify" style="font-size:14.0px">
                        <em>{{ __('home-fund-performance.disclaimer') }}</em>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
