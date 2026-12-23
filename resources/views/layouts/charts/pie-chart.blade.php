<div class="block block-block-content">
@if(isAdmin())
    <div>{!! getSettingEdit($data['PieChart']['File'],['type'=> '6']) !!}</div>
@endif
    <div class="tab-content">
        <div>
            @if (!empty($data['PieChart']['Title1']))
            <h3>{!! getSettingEdit($data['PieChart']['Title1'] ) !!}</h3>
            @endif
            @if (!empty($data['PieChart']['Title2']))
            <h4>{!! getSettingEdit($data['PieChart']['Title2'] ) !!}</h4>
            @endif
        </div>
        <div>
            <div class="container-pie-chart">
                <div class="pie-chart-info">
                    <!-- Dropdown list choose date to show data -->
                    <div class="select-dates-wrapper">
                        <label for="">{{ __('fund-performance.select_dates_label') }}</label>
                        <select id="chart_custom_{{ $pieId }}" onchange="onPieSelectChange(this.selectedIndex, {{ $pieId }});">
                        </select>
                        </label>
                    </div>
                    <!-- Dropdown list choose date to show data | END -->
                </div>
                <!-- Pie Graph base on ChartJS -->
                <div id="pie-chart-custom" class="row">
                    <div id="pie-chart-shape" class="col-5">
                        <div class="chartjs-size-monitor">
                            <div class="chartjs-size-monitor-expand">
                                <div class=""></div>
                            </div>
                            <div class="chartjs-size-monitor-shrink">
                                <div class=""></div>
                            </div>
                        </div>
                        <canvas id="pie-chart-{{ $pieId }}" height="300" width="348" style="display: block; width: 348px; height: 300px;" class="chartjs-render-monitor"></canvas>
                    </div>
                    <div id="pie-chart-legend" class="pl-5 col-5">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>