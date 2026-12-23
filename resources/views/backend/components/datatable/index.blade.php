<div class="row p-0">
    <div id="tableActions" class="mb-4 p-md-0"></div>
</div>
<?php $filter = []; ?>
@foreach ($config['config'] as $key => $c)
    @if (isset($c['filter']))
        <?php
            $temp =$c['filter'];
            $temp['key'] = $key;
            $temp['name'] = $c['name'];
            $filter[] = $temp;
        ?>
    @endif
@endforeach

@if (count($filter) > 0)
    @include('backend.components.datatable.filter', ['filter' => $filter])
@endif

<div class="row p-0">
    <div id="tableActions" class="mb-4 p-md-0"></div>
</div>
<div class="overflow-auto py-2">
    <table class="table display admin_datatable" filter="{{json_encode($filter)}}" config="{{$configJson}}">
        <thead>
        <tr>
            @foreach ($config['config'] as $c)
            
                @if (isset($c['width']))
                    <th width="{{ $c['width'] }}">{{ $c['label'] }}</th>
                @elseif ($c['label']  === "Action")
                    <th width="100px">{{ $c['label'] }}</th>
                @else
                    <th>{{ $c['label'] }}</th>
                @endif

            @endforeach
        </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

@vite(['resources/backend/datatables/datatables.js'])
