<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Tên',
                'name' => 'name',
            ])
        </div>
    </div>
        <div class="col-xs-12 col-sm-12 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'label' => 'Email',
                    'name' => 'email',
                    'type' => 'email'
                ])
            </div>
        </div>

    <div class="col-xs-12 col-sm-12 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Mã Code',
                'name' => 'source',
            ])
        </div>
    </div>
    @if($action != 'update')
        @can($routePage.'-publisher')
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="form-group">
                    @include('backend.components.form.render_form.select', [
                        'label' => 'Status',
                        'name' => 'status',
                        'options' => config('global.common_status')
                    ])
                </div>
            </div>
        @endcan
    @endif

</div>


