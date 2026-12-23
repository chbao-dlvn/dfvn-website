@if(isAdmin())
<div>{!! getSettingEdit($data['LineChart']['PortfolioFile'],['type'=> '0']) !!}</div>
@endif
<div class="content">
    <div class="performance-flex-container">
        <div class="ds-1col clearfix">
            <div>
                <div>
                    <h4 class="performance">{{ __('portfolio-performance.title') }}</h4>
                </div>
            </div>
            <div>
                <div>
                    <div id="chart_info-7480" class="performance chart-info" style="margin: 18px 0">
                        <div class="select-wrapper">
                            <select id="chart_custom_7480" "="" onchange=" onSelectChange(this.selectedIndex,7480);">
                                @foreach ($data['LineChart']['PortfolioFileHeader'] as $k => $item)
                                <option value="{{ $loop->index }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span id="update_on7480">Update On: 11/6/2024</span>
                        <div class="row chart-unit-row">
                            <div class="col-6 col-md-4">
                                <h5>{{ __('portfolio-performance.nav_ccq') }}</h5>
                                <p id="chart-unit-17480" class="chart-unit-1">{{ __('portfolio-performance.nav_ccq_value') }}</p>
                            </div>
                            <div class="col-6 col-md-4">
                                <h5>{{ __('portfolio-performance.change_previous_period') }}</h5>
                                <p id="chart-unit-27480" class="chart-unit-2 nav-up">{{ __('portfolio-performance.change_previous_period_value') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>{{ __('portfolio-performance.change_previous_percent') }}</h5>
                                <p id="chart-unit-37480" class="chart-unit-3 arrow-up">{{ __('portfolio-performance.change_previous_percent_value') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="main-chart">
                        <br>
                        <div id="filter-row-7480">
                            <button id="btnChart">{{ __('portfolio-performance.filter_1_month') }}</button>
                            <button id="btnChart">{{ __('portfolio-performance.filter_3_months') }}</button>
                            <button id="btnChart">{{ __('portfolio-performance.filter_6_months') }}</button>
                            <button id="btnChart">{{ __('portfolio-performance.filter_ytd') }}</button>
                            <button id="btnChart">{{ __('portfolio-performance.filter_year') }}</button>
                            <button id="btnChart" class="btnChart">{{ __('portfolio-performance.filter_all') }}</button>
                        </div>
                        <div class="chart-date">
                            <div class="chart-date-start" style="padding-left:6px;">
                                <span>{{ __('portfolio-performance.date_from') }}</span>
                                <input id="inpStart-7480" type="date" style="display: none;">
                                <div class="inner-addon right-addon">
                                    <i class="glyphicon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                        </svg>
                                    </i>
                                    <input id="datePickerStart-7480" type="text" class="datetime-picker">
                                </div>
                            </div>
                            <div class="chart-date-end">
                                <span>{{ __('portfolio-performance.date_to') }}</span>
                                <input id="inpEnd-7480" type="date" style="display: none;">
                                <div class="inner-addon right-addon">
                                    <i class="glyphicon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                        </svg>
                                    </i>
                                    <input id="datePickerEnd-7480" type="text" class="datetime-picker">
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="chart_custom-file">
                        <p class="chart_suite-table-caption"></p>
                        <div style="width: 100%">
                            <div style="width: 100%; margin-left: -3%; height: 320px;" id="chart_custom-7480" onclick="">
                                <div style="text-align: left; position: relative; width: 590px; height: 320px;"><canvas width="590" height="320" style="position: absolute; width: 590px; height: 320px;"></canvas><canvas width="590" height="320" style="position: absolute; width: 590px; height: 320px;"></canvas><canvas class="dygraph-rangesel-bgcanvas" width="483" height="40" style="position: absolute; z-index: 9; top: 280px; left: 102px; width: 483px; height: 40px;"></canvas><canvas class="dygraph-rangesel-fgcanvas" width="483" height="40" style="position: absolute; z-index: 9; cursor: move; top: 280px; left: 102px; width: 483px; height: 40px;"></canvas><img class="dygraph-rangesel-zoomhandle" width="9" height="16" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAkAAAAQCAYAAADESFVDAAAAAXNSR0IArs4c6QAAAAZiS0dEANAAzwDP4Z7KegAAAAlwSFlzAAAOxAAADsQBlSsOGwAAAAd0SU1FB9sHGw0cMqdt1UwAAAAZdEVYdENvbW1lbnQAQ3JlYXRlZCB3aXRoIEdJTVBXgQ4XAAAAaElEQVQoz+3SsRFAQBCF4Z9WJM8KCDVwownl6YXsTmCUsyKGkZzcl7zkz3YLkypgAnreFmDEpHkIwVOMfpdi9CEEN2nGpFdwD03yEqDtOgCaun7sqSTDH32I1pQA2Pb9sZecAxc5r3IAb21d6878xsAAAAAASUVORK5CYII=" style="position: absolute; z-index: 10; visibility: visible; cursor: col-resize; left: 97.5px; top: 292px;" alt="chart-custom"><img class="dygraph-rangesel-zoomhandle" width="9" height="16" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAkAAAAQCAYAAADESFVDAAAAAXNSR0IArs4c6QAAAAZiS0dEANAAzwDP4Z7KegAAAAlwSFlzAAAOxAAADsQBlSsOGwAAAAd0SU1FB9sHGw0cMqdt1UwAAAAZdEVYdENvbW1lbnQAQ3JlYXRlZCB3aXRoIEdJTVBXgQ4XAAAAaElEQVQoz+3SsRFAQBCF4Z9WJM8KCDVwownl6YXsTmCUsyKGkZzcl7zkz3YLkypgAnreFmDEpHkIwVOMfpdi9CEEN2nGpFdwD03yEqDtOgCaun7sqSTDH32I1pQA2Pb9sZecAxc5r3IAb21d6878xsAAAAAASUVORK5CYII=" style="position: absolute; z-index: 10; visibility: visible; cursor: col-resize; left: 580.5px; top: 292px;" alt="chart-custom"><input type="text" class="dygraph-roller" size="2" style="display: none; top: 231px; left: 103px;">
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 222.973px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">0%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 162.528px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">50%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 102.083px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">100%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; top: 41.6372px; left: 3px; text-align: right;">
                                        <div class="dygraph-axis-label dygraph-axis-label-y">150%</div>
                                    </div>
                                    <div style="position: absolute; font-size: 14px; width: 96px; text-align: center; top: 259px; left: 288.122px;">
                                        <div class="dygraph-axis-label dygraph-axis-label-x">2020</div>
                                    </div>
                                    <div class="dygraph-legend" style="left: 146px; top: 178.532px;"><b>Date</b>: <i>6/10/2015</i><br>
                                        <div class="dygraph-legend-line" style="border-bottom-color: rgb(102,0,128);"></div> <span style="color:rgb(102,0,128)">QUY TANG TRUONG</span>: <b>10.119,2</b>
                                    </div>
                                </div>
                            </div>
                            <script>
                                var charts, graphs;
                                let inpStart, inpEnd, datePickerStart, datePickerEnd;
                                inpStart = document.getElementById('inpStart-' + 7480);
                                inpEnd = document.getElementById('inpEnd-' + 7480);
                                datePickerStart = document.getElementById('datePickerStart-' + 7480);
                                datePickerEnd = document.getElementById('datePickerEnd-' + 7480);
                                let chartleft = document.querySelector('[id^=chart_info]');
                                let chartLeft = chartleft.id.split('-')[1];
                                if (charts === undefined) {
                                    charts = {};
                                }
                                charts[7480] = @json($data['LineChart']['DataPortfolio']);
                                let arr = charts[7480];
                                for (let i = 0; i < arr.length; ++i) {
                                    for (let j = 0; j < arr[i].length; ++j) {
                                        if (j === 0 && i !== 0) {
                                            arr[i][j] = parseToDate(arr[i][j]).getTime() / 1000;
                                        }
                                    }
                                }
                                
                                inpStart.value = parseDate(new Date(arr[1][0] * 1000))
                                inpEnd.value = parseDate(new Date(arr[arr.length - 1][0] * 1000))
                                inpStart.min = inpStart.value;
                                inpStart.max = inpEnd.value;
                                inpEnd.min = inpStart.value;
                                inpEnd.max = inpEnd.value;

                                datePickerStart.value = parseDateDDMMYYYY(new Date(arr[1][0] * 1000));
                                datePickerEnd.value= parseDateDDMMYYYY(new Date(arr[arr.length - 1][0] * 1000));
                                datePickerStart.min = datePickerStart.value;
                                datePickerStart.max = datePickerEnd.value;
                                datePickerEnd.min = datePickerStart.value;
                                datePickerEnd.max = datePickerEnd.value;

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

                                function bindDateInp(date, inp) {
                                    if (inp != null) {
                                        inp.value = parseDate(new Date(date));
                                    }
                                }
                                if (graphs === undefined) {
                                    graphs = {};
                                }

                                function arrayToCSV(twoDiArray) {
                                    let csvRows = [];
                                    for (let i = 0; i < twoDiArray.length; ++i) {
                                        for (let j = 0; j < twoDiArray[i].length; ++j) {
                                            if (isNaN(twoDiArray[i][j])) {
                                                twoDiArray[i][j] = '\"' + twoDiArray[i][j] + '\"'; // Handle elements that contain commas
                                            }
                                        }
                                        csvRows.push(twoDiArray[i].join('\t'));
                                    }
                                    return csvRows.join('\r\n');
                                }

                                function buildCheckboxCompare(id, markup, suiteid) {
                                    let result = "<div class='row'>";
                                    for (let i = 1; i < 4; i++) {
                                        let perfChkId = id + "-chk-" + (i - 1);
                                        let seriesIndex = i - 1;
                                        result += "<div class='div-checkbox'>" + "<label class='performance-checkbox-label container-checkbox' for=\"" + perfChkId + "\">" +
                                            markup[0][i] + "<input class='performance-checkbox' type=\"checkbox\" id=\"" + perfChkId + "\" seriesindex=\"" + seriesIndex +
                                            "\" chartid=\"" + suiteid + "\" onclick=\"onCkbChange(this)\">" + "<span class='checkmark-checkbox'></span>" + "</label>" + "</div>";
                                    }
                                    result += "</div>";
                                    var dom = document.getElementById(id);
                                    dom.innerHTML += result;
                                }

                                function separateNumByLang(v) {
                                    let langSeporator = {
                                        'en': ['.', ','],
                                        'vi': [',', '.']
                                    }
                                    let language = 'en';
                                    if (window.location.href.indexOf('vi') > -1) {
                                        language = 'vi'
                                    }
                                    return (Math.round(v * 100) / 100).toString().replace('.', langSeporator[language][0]).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1' + langSeporator[language][1]).trim();
                                }

                                function buildChartViaDyGraphs(id, markup, yChar, val) {
                                    let newdata = filterData(markup);
                                    let data = arrayToCSV(markup);
                                    var graphdom = document.getElementById(id);
                                    let graph = new Dygraph(graphdom, data, {
                                        fillGraph: false,
                                        drawGrid: false,
                                        strokeWidth: 1.5,
                                        drawPoints: true,
                                        pointSize: 1.5,
                                        legend: "follow",
                                        showRangeSelector: true,
                                        rangeSelectorPlotFillColor: '#b0ccdd',
                                        axisLabelWidth: screen.width * 0.05,
                                        legendFormatter: function(data) {
                                            var html = "";
                                            if (data.xHTML !== undefined) {
                                                html = '<b>' + this.getLabels()[0].replace(/"/g, "") + '</b>' + ': ' + '<i>' + formatMMDDYYYToDDMMYYYY(data.xHTML) + '</i>';
                                            }
                                            data.series.forEach(function(series) {
                                                if (!series.isVisible)
                                                    return;
                                                let lb = series.labelHTML.split('|');
                                                let color = series.color
                                                labeledData = '<span style="color:' + color + '">' + lb[lb.length - 1].replace(/&quot;/g, "") + '</span>';
                                                if (series.yHTML !== undefined) {
                                                    if (val !== undefined) {
                                                        labeledData += ': ' + '<b>' + separateNumByLang(val[series.yHTML]) + '</b>';
                                                    } else {
                                                        labeledData += ': ' + '<b>' + separateNumByLang(series.yHTML) + '</b>';
                                                    }
                                                }
                                                if (series.isHighlighted) {
                                                    labeledData = '<b>' + labeledData + '</b>';
                                                }
                                                html += '<br>' + series.dashHTML + ' ' + labeledData;
                                            });
                                            return html;
                                        },
                                        xValueParser: function(x) {
                                            return parseInt(x) * 1000;
                                        },
                                        axes: {
                                            x: {
                                                ticker: Dygraph.dateTicker,
                                                axisLabelFormatter: Dygraph.dateAxisLabelFormatter,
                                                valueFormatter: function(ms) {
                                                    let date = new Date(ms);
                                                    return Drupal.t(date.toLocaleDateString());
                                                }
                                            },
                                            y: {
                                                valueFormatter: function(v) {
                                                    return v;
                                                },
                                                axisLabelFormatter: function(v) {
                                                    return separateNumByLang(v) + yChar;
                                                }
                                            }
                                        }
                                    });
                                    graphs[id.toString()] = graph;
                                    graphs[id].setVisibility(0, false);
                                    graphs[id].setVisibility(1, false);
                                    graphs[id].setVisibility(2, false);
                                    var imgChart = document.getElementsByClassName("dygraph-rangesel-zoomhandle");
                                    for (i = 0; i < imgChart.length; i++) {
                                        imgChart[i].setAttribute('alt', 'chart-custom')
                                    }
                                    // buildCheckboxCompare("chart-compare-" + id.slice(id.lastIndexOf('-') + 1, id.length), markup, id);
                                }

                                function buildBlockChartInfo(id, markupDefault, option) { // build block chart info
                                    let select_option = document.getElementById("chart_custom_" + id);
                                    let update_on = document.getElementById("update_on" + id);
                                    let nav_unit = document.getElementById("chart-unit-1" + id);
                                    let nav_unit_change_vnd = document.getElementById("chart-unit-2" + id);
                                    let nav_unit_change_per = document.getElementById("chart-unit-3" + id);
                                    // Default Column Excel
                                    let defaultCol = 7;
                                    let columnNumber = defaultCol + option
                                    const markup = markupDefault.filter(mk => !isEmpty(mk[columnNumber]))

                                    let update_on_value = new Date(markup[markup.length - 1][0] * 1000).toLocaleDateString('en-GB');
                                    let nav_unit_value = Math.round(markup[markup.length - 1][columnNumber] * 100) / 100;
                                    let nav_unit_change_vnd_value = (markup[markup.length - 1][columnNumber]) - (markup[markup.length - 2][columnNumber])
                                    let nav_unit_change_per_value = ((markup[markup.length - 1][columnNumber] / markup[markup.length - 2][columnNumber]) - 1) * 100;
                                    if (nav_unit !== 0 && nav_unit_change_vnd !== 0 && nav_unit_change_per !== 0) {
                                        /*innerText*/
                                        if ( /*@cc_on!@*/ false || !!document.documentMode == true) {
                                            update_on.innerText = Drupal.t("Update On: ") + update_on_value;
                                            nav_unit.innerHTML = separateNumByLang(nav_unit_value);
                                            nav_unit_change_vnd.innerHTML = separateNumByLang(nav_unit_change_vnd_value);
                                            nav_unit_change_per.textContent = separateNumByLang(nav_unit_change_per_value);
                                        } else {
                                            update_on.innerHTML = Drupal.t("Update On: ") + update_on_value;
                                            nav_unit.innerHTML = separateNumByLang(nav_unit_value);
                                            nav_unit_change_vnd.innerHTML = separateNumByLang(nav_unit_change_vnd_value);
                                            nav_unit_change_per.textContent = separateNumByLang(nav_unit_change_per_value);
                                        }
                                    }
                                    if (nav_unit_change_per_value > 0) {
                                        nav_unit_change_per.classList.add("arrow-up");
                                    } else {
                                        nav_unit_change_per.classList.add("arrow-down");
                                    }
                                    if (nav_unit_change_vnd_value > 0) {
                                        nav_unit_change_vnd.classList.add("nav-up");
                                    } else {
                                        nav_unit_change_vnd.classList.add("nav-down");
                                    }
                                    let filterOption;
                                    if (window.location.href.split("/")[3] == "en") {
                                        filterOption = {
                                            '1 month': {
                                                'days': 0,
                                                'months': 1
                                            },
                                            '3 months': {
                                                'days': 0,
                                                'months': 3
                                            },
                                            '6 months': {
                                                'days': 0,
                                                'months': 6
                                            },
                                            'YTD': {
                                                'days': -1
                                            },
                                            'Year': {
                                                'days': 0,
                                                'months': 12
                                            },
                                            'All': {}
                                        }
                                    } else {
                                        filterOption = {
                                            '1 tháng': {
                                                'days': 0,
                                                'months': 1
                                            },
                                            '3 tháng': {
                                                'days': 0,
                                                'months': 3
                                            },
                                            '6 tháng': {
                                                'days': 0,
                                                'months': 6
                                            },
                                            'YTD': {
                                                'days': -1
                                            },
                                            'Năm': {
                                                'days': 0,
                                                'months': 12
                                            },
                                            'Tất cả': {}
                                        }
                                    }
                                    let filter_option = document.getElementById('filter-row-' + id);
                                    Array.prototype.slice.call(filter_option.children).forEach(function(v, i) {
                                        if (i === 5) {
                                            v.setAttribute('class', 'btnChart');
                                        }
                                        v.addEventListener('click', function() {
                                            Array.prototype.slice.call(filter_option.children).forEach(function(va) {
                                                va.removeAttribute('class')
                                            })
                                            buildChartViaDyGraphs('chart_custom-' + id, viewFundByIDCAF(normalizeMarkupValue(charts[id], '%'),
                                                parseInt(document.getElementById('chart_custom_' + id).value) + 4,
                                                filterDate(filterOption[v.innerHTML])
                                            ), "")
                                            v.setAttribute('class', 'btnChart')
                                            let d = filterDate(filterOption[v.innerHTML])
                                            bindDateInp(d.startDate, document.getElementById('inpStart-' + id));
                                            bindDateInp(d.endDate, document.getElementById('inpEnd-' + id));
                                            bindDateInpDDMMYYYY(d.startDate, document.getElementById('datePickerStart-' + id));
                                            bindDateInpDDMMYYYY(d.endDate, document.getElementById('datePickerEnd-' + id));
                                            fillChk(id);
                                        });
                                    });
                                }

                                function genArrowByValue(tag, oldValue, newValue) {
                                    if (newValue >= oldValue) {
                                        tag = "↑";
                                    } else {
                                        tag = "&#x21A1;";
                                    }
                                    return tag;
                                }

                                function initChart(id, markup, option) {
                                    if (typeof Drupal === 'object') {
                                        var chartInforMarkup = markup;
                                        var markup = normalizeMarkup(markup, '%');
                                        var x = document.getElementById('chart_custom-' + id);
                                        x.innerHTML = '';
                                        buildChartViaDyGraphs('chart_custom-' + id, viewFundByID(markup, option + 4, filterDate({})), "%", markup.val);
                                        var comparedom = document.getElementById('chart-compare-' + id);
                                        comparedom.innerHTML = '';
                                        //buildCheckboxCompare('chart-compare-' + id, markup.percent, 'chart_custom-' + id);
                                        buildBlockChartInfo(id, chartInforMarkup, option);
                                    }
                                }

                                function fillChk(id) {
                                    Array.prototype.slice.call(document.querySelectorAll('[id^=chart-compare-' + id + '-chk]')).forEach(function(elm) {
                                        let chartid = elm.getAttribute('chartid');
                                        let seriesIndex = elm.getAttribute('seriesindex');
                                        graphs[chartid].setVisibility(seriesIndex, elm.checked);
                                    })
                                }

                                function onCkbChange(elm) {
                                    let chartid = elm.getAttribute('chartid');
                                    let seriesIndex = elm.getAttribute('seriesindex');
                                    graphs[chartid].setVisibility(seriesIndex, elm.checked);
                                }

                                function onSelectChange(i, chartId) {
                                    let markup = normalizeMarkup(charts[chartId], '%');

                                    let dataFilter = charts[chartId];
                                    if (i == 1) {
                                        markup = normalizeMarkup(filterMarkup(charts[chartId]), '%');
                                        dataFilter = filterMarkup(charts[chartId]);
                                    }
                                    inpStart = document.getElementById('inpStart-' + chartId);
                                    inpEnd = document.getElementById('inpEnd-' + chartId);
                                    inpStart.value = parseDate(new Date(dataFilter[1][0] * 1000));
                                    inpEnd.value = parseDate(new Date(dataFilter[dataFilter.length - 1][0] * 1000));
                                    buildChartViaDyGraphs('chart_custom-' + chartId, viewFundByID(markup, i +
                                        4, filterDate({})), "%", markup.val);
                                    //fillChk(chartId);
                                    buildBlockChartInfo(chartId, charts[chartId], i * 2);
                                    // set default all
                                    let filter_option = document.getElementById('filter-row-' + chartId);
                                    Array.prototype.slice.call(filter_option.children).forEach(function(v, i) {
                                        v.removeAttribute('class', 'btnChart');
                                        if (i === 5) {
                                            v.setAttribute('class', 'btnChart');
                                        }
                                    });
                                }

                                function onSelectChangeCAF(i, chartId) {
                                    let markup = normalizeMarkup(charts[chartId], '%');
                                    let dataFilter = charts[chartId];
                                    if (i == 1) {
                                        markup = normalizeMarkup(filterMarkup(charts[chartId]), '%');
                                        dataFilter = filterMarkup(charts[chartId]);
                                    }
                                    inpStart = document.getElementById('inpStart-' + chartId);
                                    inpEnd = document.getElementById('inpEnd-' + chartId);
                                    inpStart.value = parseDate(new Date(dataFilter[1][0] * 1000));
                                    inpEnd.value = parseDate(new Date(dataFilter[dataFilter.length - 1][0] * 1000));
                                    buildChartViaDyGraphs('chart_custom-' + chartId, viewFundByID(markup, i +
                                        4, filterDate({}), chartId, markup), "%", markup.val);
                                    buildBlockChartInfo(chartId, charts[chartId], i * 2);
                                    // set default all
                                    let filter_option = document.getElementById('filter-row-' + chartId);
                                    Array.prototype.slice.call(filter_option.children).forEach(function(v, i) {
                                        v.removeAttribute('class', 'btnChart');
                                        if (i === 5) {
                                            v.setAttribute('class', 'btnChart');
                                        }
                                    });
                                }

                                function filterByInpChange() {
                                    let markup = normalizeMarkup(charts[7480], '%');
                                    buildChartViaDyGraphs('chart_custom-' + 7480, viewFundByID(markup, parseInt(document.getElementById('chart_custom_' + 7480).value) + 4, {
                                        startDate: new Date(inpStart.value),
                                        endDate: new Date(inpEnd.value)
                                    }), "%", markup.val);
                                    fillChk(7480);
                                }
                                inpStart.addEventListener('change', function() {
                                    if ((inpStart.value <= inpStart.max && inpStart.value >= inpStart.min) && (inpEnd.value <= inpEnd.max && inpEnd.value >= inpEnd.min) &&
                                        (inpStart.value <= inpEnd.value)) {
                                        let firstDate = new Date(inpStart.value);
                                        let secondDate = new Date(inpEnd.value);
                                        let oneDay = 24 * 60 * 60 * 1000;
                                        let diffDays = Math.round(Math.abs((firstDate - secondDate) / oneDay));
                                        if (diffDays < 30) {
                                            let newDate = new Date(inpEnd.value);
                                            newDate.setMonth(newDate.getMonth() - 1);
                                            inpStart.value = parseDate(newDate);
                                        }
                                        if (inpStart.value === '') {
                                            let markup = normalizeMarkup(charts[7480], '%');
                                            buildChartViaDyGraphs('chart_custom-' + 7480, viewFundByID(markup,
                                                parseInt(document.getElementById('chart_custom_' + 7480).value) + 4, filterDate({
                                                    'months': 12
                                                })), "%", markup.val);
                                            let d = filterDate({
                                                'months': 12
                                            });
                                            bindDateInp(d.startDate, document.getElementById('inpStart-' + 7480));
                                        }
                                        filterByInpChange();
                                    } else {
                                        let markup = normalizeMarkup(charts[7480], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7480, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7480).value) + 4, filterDate({
                                                'months': 12
                                            })), "%", markup.val);
                                        let d = filterDate({
                                            'months': 12
                                        });
                                        bindDateInp(d.startDate, document.getElementById('inpStart-' + 7480));
                                    }
                                });

                                document.querySelector('#datePickerStart-' + 7480).addEventListener("change", function(e) {
                                    inpStart.value = parseDate(new Date(formatDDMMYYYYToMMDDYYY(e.target.value)));
                                    inpStart.dispatchEvent(new Event("change"));
                                });

                                document.querySelector('#datePickerEnd-' + 7480).addEventListener("change", function(e) {
                                    inpEnd.value = parseDate(new Date(formatDDMMYYYYToMMDDYYY(e.target.value)));
                                    inpEnd.dispatchEvent(new Event("change"));
                                });
                                
                                inpEnd.addEventListener('change', function() {
                                    if ((inpStart.value <= inpStart.max && inpStart.value >= inpStart.min) && (inpEnd.value <= inpEnd.max && inpEnd.value >= inpEnd.min) &&
                                        (inpEnd.value >= inpStart.value)) {
                                        let firstDate = new Date(inpStart.value);
                                        let secondDate = new Date(inpEnd.value);
                                        let oneDay = 24 * 60 * 60 * 1000;
                                        let diffDays = Math.round(Math.abs((firstDate - secondDate) / oneDay));
                                        if (diffDays < 30) {
                                            let newDate = new Date(inpStart.value);
                                            newDate.setMonth(newDate.getMonth() + 1);
                                            inpEnd.value = parseDate(newDate);
                                        }
                                        if (inpEnd.value === '') {
                                            let d = new Date(inpStart.value);
                                            d.setMonth(d.getMonth() + 3);
                                            let markup = normalizeMarkup(charts[7480], '%');
                                            buildChartViaDyGraphs('chart_custom-' + 7480, viewFundByID(markup, parseInt(document.getElementById('chart_custom_' + 7480).value) + 4, {
                                                startDate: new Date(inpStart.value),
                                                endDate: new Date(d.toLocaleDateString())
                                            }), "%", markup.val);
                                            bindDateInp(d, document.getElementById('inpEnd-' + 7480));
                                        }
                                        filterByInpChange();
                                    } else {
                                        let markup = normalizeMarkup(charts[7480], '%');
                                        buildChartViaDyGraphs('chart_custom-' + 7480, viewFundByID(markup,
                                            parseInt(document.getElementById('chart_custom_' + 7480).value) + 4, filterDate({
                                                'months': 12
                                            })), "%", markup.val);
                                        let d = filterDate({
                                            'months': 12
                                        });
                                        bindDateInp(d.startDate, document.getElementById('inpStart-' + 7480));
                                    }
                                });
                                window.onload = function() {
                                    var indexChart = 0;
                                    Object.keys(charts).forEach(function(key) {
                                        initChart(key, charts[key], 0);
                                        var selection = document.getElementById('chart_custom_' + key);
                                        /*
                                            if(indexChart > 0) {
                                                selection.setAttribute("onchange", 'onSelectChange(this.selectedIndex,' + key + ');');
                                            }else{
                                                selection.setAttribute("onchange", 'onSelectChange(this.selectedIndex,' + key + ');');
                                            }
                                        */
                                        selection.setAttribute("onchange", 'onSelectChange(this.selectedIndex,' + key + ');');
                                        indexChart++;
                                    });
                                }

                                function filterData(data) {
                                    var result = [];
                                    var jsonToArray = [];
                                    for (var i in data)
                                        jsonToArray.push([
                                            i, data[i]
                                        ]);
                                    var result = jsonToArray.map(function(row) {
                                        return row[2];
                                    });
                                    return result;
                                }

                                function filterMarkup(markup) {
                                    var filtered = [];
                                    for (var i = 0; i < markup.length; i++) {
                                        if (markup[i][9] == 0 && markup[i][10] == 0) {
                                            continue;
                                        } else {
                                            filtered.push(markup[i]);
                                        }
                                    }
                                    return filtered;
                                }
                            </script>
                        </div>
                        <div class="chart_suite-description"></div>
                    </div>
                    <!-- Checkbox compare stock company -->
                    <div class="chart-compare" id="chart-compare-7480"></div>
                </div>
            </div>
        </div>
    </div>
</div>
