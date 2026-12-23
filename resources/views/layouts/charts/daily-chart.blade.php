<div class="block block-block-content" style="margin-top: 32px !important">
@if(isAdmin())
    <div>{!! getSettingEdit($data['DailyChart']['File'],['type'=> '6']) !!}</div>
@endif
    <div class="content" id="navdaily">
        <div>
            @if (!empty($data['DailyChart']['Title1']))
            <h3>{!! getSettingEdit($data['DailyChart']['Title1'] ) !!}</h3>
            @endif
        </div>
        <div>
            <div id="daily-table-custom">
                <div class="select-dates-wrapper">
                    <label for="">{{ __('fund-performance.select_Year_label') }} 
                        <select id="getvalYear_{{ $dailyId }}" onchange="getvalYear(this.value);">
                        </select>
                    </label>
                    <label for="">{{ __('fund-performance.select_month_label') }} 
                        <select id="getvalMonth_{{ $dailyId }}" onchange="getvalMonth(this.value);">
                        </select>
                    </label>
                </div>
            </div>
            <div id="daily-table-{{ $dailyId }}" class="table-dfvn">
            </div>
            <div class="data-null"></div>
            <script>
                var idDaily = {{ $dailyId }};
                var markupDaily = @json($data['DailyChart']['Data']);

                renderHoldTable(idDaily, markupDaily);
                initFilter();
                
                function renderHoldTable(idDaily, markupDaily) {
                    
                    let contextDaily = document.getElementById('getvalYear_' + idDaily);
                    let tableNAV = document.getElementById('daily-table-' + idDaily);
                    let headersDaily = [];
                    markupDaily[0].forEach(function(c) {
                        headersDaily.push(c.split('|'));
                    })
                    let tableDaily = document.createElement('table');
                    contextDaily.appendChild(tableDaily);
                    tableDaily.setAttribute("id", "table-data-daily");
                    let row = document.createElement('tr');
                    for (let i = 0; i < headersDaily.length; i++) {
                        let cell = document.createElement('th');
                        cell.appendChild(document.createTextNode(headersDaily[i]));
                        row.appendChild(cell);
                    }
                    tableDaily.appendChild(row);
                    tableNAV.appendChild(tableDaily);
                    tableData = markupDaily.slice(1);
                    addRowToTableDaily(tableData, tableDaily, idDaily);
                    onTableDailySelectChangeValue(tableData, tableDaily, idDaily);
                }

                function addRowToTableDaily(tableData, tableDaily, idDaily) {
                    if (tableData == '') {
                        DataNull()
                    } else {
                        RemoveData()
                        for (let j = 0; j < tableData.length; j++) {
                            var r = document.createElement('tr');
                            for (f = 0; f < tableData[0].length; f++) {
                                var td = document.createElement('td');
                                var value = tableData[j][f] === undefined ? "" : tableData[j][f];
                                td.appendChild(document.createTextNode(value.trim()));
                                r.appendChild(td);
                                tableDaily.appendChild(r);
                            }
                        }
                    }
                }

                function onTableDailySelectChangeValue(tableData, tableDaily, idDaily) {
                    let arrValue = [];
                    for (i = 0; i < tableData.length; i++) {
                        var value = (tableData[i][0].split("/")[2]);
                        arrValue.push(value);
                    }
                    var uniq = arrValue.reduce(function(a, b) {
                        if (a.indexOf(b) < 0) a.push(b);
                        return a;
                    }, []);
                    uniq.sort(sortNumber);
                    var year = document.getElementById('getvalYear_' + idDaily);
                    //  if (window.location.href.split("/")[3] == "vi") {
                    //   year.options[year.options.length] = new Option('-Tất cả-', '-1');
                    //   }else{
                    //   year.options[year.options.length] = new Option('-Any-', '-1');
                    // }
                    for (j = 0; j < uniq.length; j++) {
                        year.options[year.options.length] = new Option(uniq[j], uniq[j]);
                    }
                    var month = document.getElementById('getvalMonth_' + idDaily);
                    // if (window.location.href.split("/")[3] == "vi") {
                    //   month.options[month.options.length] = new Option('-Tất cả-', '-1');
                    //  }else{
                    //  month.options[month.options.length] = new Option('-Any-', '-1');
                    //  }
                    for (j = 1; j <= 12; j++) {
                        month.options[month.options.length] = new Option(j, ("0" + j).slice(-2));
                    }
                }

                function getvalYear(Years) {
                    var newData = markupDaily;
                    var newArr = [];
                    var newArr1 = [];
                    let selYear = Years;
                    let table = document.getElementById('table-data-daily');
                    var e = document.getElementById("getvalMonth_" + idDaily);
                    var strMonth = e.options[e.selectedIndex].value;
                    for (i = 1; i < newData.length; i++) {
                        if (selYear.value === newData[i][0].split("/")[1]) {
                            newArr.push(newData[i]);
                        }
                    }
                    if (strMonth < 0) {
                        filterYear(selYear)
                        if (strMonth < 0 && selYear < 0) {
                            removeTable()
                            addRowToTableDaily(newArr, table, idDaily)
                        }
                    } else if (selYear > 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (selYear === newData[i][0].split("/")[2] && strMonth === newData[i][0].split("/")[1]) {
                                newArr1.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr1, table, idDaily)
                    } else {
                        filterAny(selYear, strMonth)
                    }
                }

                function getvalMonth(Months) {
                    var newData = markupDaily;
                    var newArr = [];
                    var newArr1 = [];
                    let selMonth = Months;
                    let table = document.getElementById('table-data-daily');
                    var e = document.getElementById("getvalYear_" + idDaily);
                    var strYear = e.options[e.selectedIndex].value;
                    for (i = 1; i < newData.length; i++) {
                        if (selMonth === newData[i][0].split("/")[1]) {
                            newArr.push(newData[i]);
                        }
                    }
                    if (strYear < 0) {
                        filterMonth(selMonth)
                    } else if (selMonth > 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (strYear === newData[i][0].split("/")[2] && selMonth === newData[i][0].split("/")[1]) {
                                newArr1.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr1, table, idDaily)
                    } else {
                        filterAny(strYear, selMonth)
                    }
                }

                function removeTable() {
                    let table = document.getElementById('table-data-daily');
                    let rows = table.getElementsByTagName("tr").length;
                    for (let j = 1; j < rows; j++) {
                        table.deleteRow(1);
                    }
                }

                function filterAny(selYear, selMonth) {
                    var newData = markupDaily;
                    var newArr = [];
                    let table = document.getElementById('table-data-daily');
                    if (selYear > 0 && selMonth < 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (selYear === newData[i][0].split("/")[2]) {
                                newArr.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    }
                    if (selYear < 0 && selMonth > 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (selMonth === newData[i][0].split("/")[1]) {
                                newArr.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    }
                }

                function filterYear(selYear) {
                    var newData = markupDaily;
                    var newArr = [];
                    let table = document.getElementById('table-data-daily');
                    if (selYear.value > 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (selYear.value === newData[i][0].split("/")[2]) {
                                newArr.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    } else {
                        for (i = 1; i < newData.length; i++) {
                            newArr.push(newData[i]);
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    }
                }

                function filterMonth(selMonth) {
                    var newData = markupDaily;
                    var newArr = [];
                    let table = document.getElementById('table-data-daily');
                    if (selMonth > 0) {
                        for (i = 1; i < newData.length; i++) {
                            if (selMonth === newData[i][0].split("/")[1]) {
                                newArr.push(newData[i]);
                            }
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    } else {
                        for (i = 1; i < newData.length; i++) {
                            newArr.push(newData[i]);
                        }
                        removeTable()
                        addRowToTableDaily(newArr, table, idDaily)
                    }
                }

                function DataNull() {
                    let dataNull = document.getElementsByClassName("data-null")[0];
                    dataNull.innerHTML = "";
                    if (window.location.href.split("/")[3] == "vi") {
                        dataNull.innerHTML = ("Tài liệu hiện không tồn tại, vui lòng quay lại sau.");
                    } else {
                        dataNull.innerHTML = ("Document does not exist, please come back later.");
                    }
                }

                function RemoveData() {
                    let dataNull = document.getElementsByClassName("data-null")[0];
                    dataNull.innerHTML = "";
                }

                function sortNumber(a, b) {
                    return b - a;
                }

                function initFilter() {
                    var newData = markupDaily;
                    let valueFilter = newData[newData.length - 1][0].split("/")[1];
                    var e = document.getElementById("getvalMonth_" + idDaily);
                    e.value = valueFilter;
                    getvalMonth(valueFilter)
                }
            </script>
        </div>
    </div>
</div>