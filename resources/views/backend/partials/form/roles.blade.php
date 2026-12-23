<div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'required' => true,
                    'label' => 'Name',
                    'name' => 'name',
                ])
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.checkboxrole', [
                     'label' => 'Permissions',
                    'name' => 'permissions',
                    'options' => $permissions ?? [],
                ])
            </div>
        </div>

    </div>
