<div class="row">

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Login type',
                'name' => 'login_type',
                'options' => config('global.login_type')
            ])
        </div>
    </div>

        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'label' => 'Status',
                    'name' => 'status',
                    'options' => config('global.common_status')
                ])
            </div>
        </div>

        <div class="col-xs-12 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'required' => true,
                    'label' => 'Name',
                    'name' => 'name',
                ])
            </div>
        </div>

        <div class="col-xs-12 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'required' => true,
                    'label' => 'Email',
                    'name' => 'email',
                    'type' => 'email',
                ])
            </div>
        </div>

        <div class="col-xs-12 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'label' => 'Password',
                    'name' => 'password',
                    'type' => 'password'
                ])
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.input', [
                    'label' => 'Confirm Password',
                    'name' => 'confirm-password',
                    'type' => 'password'
                ])
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.select_multiple', [
                    'label' => 'Vai trò',
                    'name' => 'roles',
                    'multiple' => false,
                    'options' => $roles ?? [],
                ])
            </div>
        </div>

    </div>
