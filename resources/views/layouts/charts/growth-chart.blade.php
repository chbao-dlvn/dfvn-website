
<div class="block block-block-content fundmanagement-content">
@if(isAdmin())
    <div>{!! getSettingEdit($data['GrowthChart']['File'],['type'=> '6']) !!}</div>
@endif
    <div class="tab-content">
        <div>
            @if (!empty($data['GrowthChart']['Title1']))
            <h3>{!! getSettingEdit($data['GrowthChart']['Title1'] ) !!}</h3>
            @endif
            @if (!empty($data['GrowthChart']['Title2']))
            <h4>{!! getSettingEdit($data['GrowthChart']['Title2'] ) !!}</h4>
            @endif
        </div>
        <div class ="table table-dfvn">
            <div id="data-table-{{ $growthId }}" class ="tablefield-wrapper">
            </div>
        </div>
        <div>
            @if (!empty($data['GrowthChart']['Note']))
            {!! getSettingEdit($data['GrowthChart']['Note']) !!}
            <p><em></em></p>
            @endif
        </div>
    </div>
    <script>
        let tableData, growthKey, markup;
        if (markup === undefined) {
            markup = {};
        }
        growthKey= {{ $growthId }};
        markup = @json($data['GrowthChart']['Data']);
        
        let contextTable = document.getElementById('data-table-' + growthKey);
        if (contextTable != null) {
            renderDataTable(markup, growthKey);
        }

        function renderDataTable(markup, key) {
            let headers = [];
            markup[0].forEach(function(c) {
                headers.push(c.split('|'));
            })
            let tableDiv = document.getElementById("data-table-" + key);
            let table = document.createElement('table');
            let tbody = document.createElement('tbody');
            tableDiv.appendChild(table);
            table.setAttribute("id", "table-data-" + key);
            table.setAttribute("class", "tablefield");
            table.appendChild(tbody);

            tableData = markup.slice(0);
            tableData.forEach(function(row) {
                var rows = [];
                row.forEach(function(col) {
                    rows.push(col);
                })
                rows = rows.splice(0);
                var tr = document.createElement('tr');
                for (i = 0; i < rows.length; i++) {
                    value = rows[i];
                    var td = document.createElement('td');
                    td.appendChild(document.createTextNode(value));
                    tr.appendChild(td);
                }
                tbody.appendChild(tr);
            })
        }
    </script>
</div>
