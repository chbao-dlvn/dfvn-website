<div class="mb-3 ">
    @include('backend.components.form.render_form.input', [
        'label' => 'Phone',
        'name' => 'layout_phone_lang_'.$lang,
         'value' => $layout_phone ?? '',
    ])
</div>
<div class="mb-3 ">
    @include('backend.components.form.render_form.input', [
        'label' => 'Address',
        'name' => 'layout_address_lang_'.$lang,
        'value' => $layout_address ?? '',
    ])
</div>
