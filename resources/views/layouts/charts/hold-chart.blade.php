<div class="block block-block-content holdings-table">
@if(isAdmin())
    <div>{!! getSettingEdit($data['HoldChart']['File'],['type'=> '6']) !!}</div>
@endif
    <div class="tab-content">
        <div>
            @if (!empty($data['HoldChart']['Title2']))
            <h4>{!! getSettingEdit($data['HoldChart']['Title2'] ) !!}</h4>
            @endif
            
        </div>
        <div>
            <!-- Reused style custom of dropdown pie-chart for holdings table -->
            <div class="container-pie-chart">
                <div class="pie-chart-info">
                    <!-- Dropdown list choose date to show data -->
                    <div class="select-dates-wrapper">
                        <label for="">{{ __('fund-performance.select_dates_label') }}
                            <select id="chart_custom_{{ $holdId }}" onchange=" onTableSelectChange(this.selectedIndex,{{ $holdId }});">
                            </select>
                        </label>
                    </div>
                    <!-- Dropdown list choose date to show data | END -->
                </div>
                <!-- Style content holdings table -->
                <div id="holdings-table-custom">
                    <div id="holdings-table-{{ $holdId }}" class="table-dfvn">
                    </div>
                </div>
            </div>
            <script>
                let holdKey, pieKey;
                if (charts === undefined) {
                    charts = {};
                }
                holdKey = {{ $holdId }};
                pieKey = {{ $pieId }};
                charts[pieKey] = @json($data['PieChart']['Data']);
                charts[holdKey] = @json($data['HoldChart']['Data']);
                
                window.onload = function() {
                    initSelectValue(charts[pieKey], pieKey);
                    initSelectValue(charts[holdKey], holdKey);

                    Object.keys(charts).forEach(function(key) {
                        initChartInCAF(key, charts[key], 0);
                    });
                }

                function initSelectValue(tableData, key) {
                    let arrValue = [];
                    for (i = 1; i < tableData.length; i++) {
                        var value = tableData[i][0];
                        arrValue.push(value);
                    }
                    var uniq = arrValue.reduce(function(a, b) {
                        if (a.indexOf(b) < 0) a.push(b);
                        return a;
                    }, []);
                    uniq.sort(sortNumber);
                    var year = document.getElementById('chart_custom_'+ key);
                    for (j = 0; j < uniq.length; j++) {
                        year.options[year.options.length] = new Option(uniq[j], uniq[j]);
                    }
                }

                function initChartInCAF(id, markup, option) {
                    let chartDiv = document.querySelector('[id^=chart_info]');
                    let lineid = chartDiv.id.split('-')[1];
                    let contextPie = document.getElementById('pie-chart-' + id);
                    let contextHold = document.getElementById('holdings-table-' + id);
                    let update_on = document.getElementById("update_on" + lineid)
                    let nav_unit = document.getElementById("chart-unit-1" + lineid);
                    let nav_unit_change_vnd = document.getElementById("chart-unit-2" + lineid);
                    let nav_unit_change_per = document.getElementById("chart-unit-3" + lineid);
                    // Default Column Excel
                    let defaultCol = 7;
                    let update_on_value = new Date(markup[markup.length - 1][0] * 1000).toLocaleDateString('en-GB');
                    let nav_unit_value = Math.round(markup[markup.length - 1][defaultCol + option] * 100) / 100;
                    let nav_unit_change_vnd_value = (markup[markup.length - 1][defaultCol + option]) - (markup[markup.length - 2][defaultCol + option])
                    let nav_unit_change_per_value = ((markup[markup.length - 1][defaultCol + option] / markup[markup.length - 2][defaultCol + option]) - 1) * 100;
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
                    let filter_option = document.getElementById('filter-row-' + lineid);
                    if (filter_option) {
                        filter_option.innerHTML = "";
                        
                        Object.keys(filterOption).forEach(key => {
                            const button = document.createElement("button");
                            button.textContent = key;
                            filter_option.appendChild(button);
                        });
                    }

                    Array.prototype.slice.call(filter_option.children).forEach(function(v, i) {
                        if (i === 1) {
                            v.setAttribute('class', 'btnChart');
                            let d = filterDate(filterOption[v.innerHTML])
                            bindDateInp(d.startDate, document.getElementById('inpStart-' + id));
                            bindDateInpDDMMYYYY(d.startDate, document.getElementById('datePickerStart-' + id));
                        }
                        v.addEventListener('click', function() {
                            Array.prototype.slice.call(filter_option.children).forEach(function(va) {
                                va.removeAttribute('class')
                            })
                            buildChartViaDyGraphs('chart_custom-' + lineid, viewFundByIDCAF(normalizeMarkupValue(charts[lineid], '%'),
                                parseInt(document.getElementById('chart_custom_' + lineid).value) + 4,
                                filterDate(filterOption[v.innerHTML])
                            ), "")
                            v.setAttribute('class', 'btnChart')
                            let d = filterDate(filterOption[v.innerHTML])
                            bindDateInp(d.startDate, document.getElementById('inpStart-' + id));
                            bindDateInp(d.endDate, document.getElementById('inpEnd-' + id));
                            bindDateInpDDMMYYYY(d.startDate, document.getElementById('datePickerStart-' + id));
                            bindDateInpDDMMYYYY(d.endDate, document.getElementById('datePickerEnd-' + id));
                            fillChk(id);
                        })
                    })

                    if (id === lineid) {
                        if (nav_unit !== 0 && nav_unit_change_vnd !== 0 && nav_unit_change_per !== 0) {
                            /*innerText*/
                            if ( /*@cc_on!@*/ false || !!document.documentMode == true) {
                                update_on.innerText = "Update On:" + update_on_value;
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
                        buildChartViaDyGraphs('chart_custom-' + lineid, viewFundByIDCAF(normalizeMarkupValue(charts[lineid], '%'),
                            0 + 4,
                            filterDate({
                                'months': 3
                            })
                        ), "");
                    }
                    if (contextPie != null) {
                        renderPieChart(contextPie, markup, option, id);
                    } else if (contextHold != null) {
                        renderHoldTable(contextHold, markup, option, id);
                    }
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

                function renderLineChart(element, markup, option) {
                    let tmpdata = [];
                    if (markup && markup.length > 0) {
                        markup.forEach(function(element) {
                            let tmpData = [];
                            tmpData.push(element[0]);
                            tmpData.push(element[1]);
                            tmpdata.push(tmpData);
                        })
                    }
                    let data = arrayToCSV(tmpdata);
                    let graph = new Dygraph(
                        element,
                        data, {
                            strokeWidth: 2.0,
                            drawPoints: true,
                            pointSize: 1.5,
                            legend: "follow",
                            colors: ['#bca791'],
                            // showRangeSelector: true,
                            rangeSelectorPlotFillColor: 'rgba(188, 167, 145, 1)',
                            rangeSelectorPlotFillGradientColor: 'rgba(188, 167, 145, 0.5)',
                            axes: {
                                y: {
                                    valueFormatter: function(v) {
                                        var str = v.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,').trim();
                                        return str
                                    },
                                    axisLabelFormatter: function(v) {
                                        var str = v.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,').trim();
                                        return str;
                                    }
                                }
                            }
                        }
                    );
                }

                function renderPieChart(element, markup, option, key) {
                    // add function into select dropdown
                    let selection = document.getElementById('chart_custom_' + key);
                    selection.setAttribute("onchange",
                        "onPieSelectChange(this.selectedIndex, " + key + ");");
                    let ctx = element.getContext('2d');
                    let data = filterMarkupByDate(markup, option + 1);
                    let labels = [];
                    let dataset = [];
                    let colors = [];
                    for (let i = 1; i < data[0].length; i++) {
                        labels.push(data[0][i]);
                        dataset.push(parseFloat(data[1][i]));
                        colors.push('#4f81bd', '#c0504d', '#9bbb59', '#8064a2', '#4bacc6', '#f79646', '#2c4d75', '#772c2a', '#5f7530', '#4d3b62')
                    }
                    let config = {
                        type: 'pie',
                        data: {
                            datasets: [{
                                data: dataset,
                                backgroundColor: colors,
                            }],
                            labels: labels
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            legend: false,
                            legendCallback: function(chart) {
                                var text = [];
                                text.push('<ul class="' + chart.id + '-legend">');
                                for (var i = 0; i < chart.data.datasets[0].data.length; i++) {
                                    text.push('<li><span class="dot-pie-legend" style="background-color:' + chart.data.datasets[0].backgroundColor[i] + '"></span><span class="text-pie-legend">' + chart.data.labels[i] + '<span style="float:right"> ' + dataset[i] + '%' + '</span></span></li>');
                                }
                                text.push('</ul>');
                                return text.join("");
                            },
                            tooltips: {
                                callbacks: {
                                    label: function(tooltipItem, data) {
                                        var value = data.datasets[0].data[tooltipItem.index];
                                        if (parseInt(value) >= 1000) {
                                            return data.labels[tooltipItem.index] + ": " + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' %';
                                        } else {
                                            return data.labels[tooltipItem.index] + ":" + value + ' %';
                                        }
                                    }
                                }
                            },
                        },
                    };
                    window.myPie = new Chart(ctx, config);
                    document.getElementById('pie-chart-legend').innerHTML = window.myPie.generateLegend();
                }

                function renderHoldTable(element, markup, option, key) {
                    // add function into select dropdown
                    let selection = document.getElementById('chart_custom_' + key);
                    selection.setAttribute("onchange",
                        "onTableSelectChange(this.selectedIndex," + key + ");")

                    let headers = [];
                    markup[0].forEach(function(c) {
                        headers.push(c.split('|'));
                    })
                    let tableDiv = document.getElementById("holdings-table-" + key);
                    let table = document.createElement('table');
                    tableDiv.appendChild(table);
                    table.setAttribute("id", "table-data-" + key);
                    let row = document.createElement('tr');
                    for (let i = 1; i < headers.length; i++) {
                        let cell = document.createElement('th');
                        cell.appendChild(document.createTextNode(headers[i]));
                        row.appendChild(cell);
                    }
                    table.appendChild(row);
                    tableData = markup.slice(1);
                    //Default is the first item on listbox
                    selectedIndex = 0;
                    addRowToTable(selection[selectedIndex].label, tableData, table);
                }

                function onTableSelectChange(selectedIndex, chartID, element) {
                    let data = charts[chartID];
                    let table = document.getElementById('table-data-' + chartID);
                    let rows = table.getElementsByTagName("tr").length;
                    for (let j = 1; j < rows; j++) {
                        table.deleteRow(1);
                    }
                    //Selected cols
                    let selectedDate = document.getElementById('chart_custom_' + chartID);
                    addRowToTable(selectedDate[selectedIndex].label, data, table);
                }

                function onPieSelectChange(i, chartID) {
                    let contextPie = document.getElementById('pie-chart-' + chartID);
                    /* re-render piechart */
                    renderPieChart(contextPie, charts[chartID], i, chartID);
                }

                function addRowToTable(date, tableData, table) {
                    tableData.forEach(function(row) {
                        if (row[0] === date) {
                            var rows = [];
                            row.forEach(function(col) {
                                rows.push(col);
                            })
                            rows = rows.splice(1);
                            var tr = document.createElement('tr');
                            for (i = 0; i < rows.length; i++) {
                                value = rows[i];
                                var td = document.createElement('td');
                                td.appendChild(document.createTextNode(value));
                                tr.appendChild(td);
                            }
                            table.appendChild(tr);
                        }
                    })
                }
            </script>
        </div>
    </div>
</div>