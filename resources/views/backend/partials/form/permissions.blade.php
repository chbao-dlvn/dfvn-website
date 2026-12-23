<div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'required' => true,
                    'label' => 'Tên Quyền',
                    'name' => 'name',
                ])
            </div>
        </div>

{{--        <div class="col-xs-12 col-sm-12 col-md-12">--}}
{{--            <div class="form-group">--}}
{{--                @include('backend.components.form.render_form.input', [--}}
{{--                    'required' => true,--}}
{{--                    'label' => 'Đối tượng',--}}
{{--                    'name' => 'guard_name',--}}
{{--                    'value' => 'web',--}}
{{--                ])--}}
{{--            </div>--}}
{{--        </div>--}}

    </div>
