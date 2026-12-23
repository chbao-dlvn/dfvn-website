
<div class="accordion accordion-flush" id="accordionFlushExample">
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-heading0">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse0" aria-expanded="false" aria-controls="flush-collapse0">
                Phần  Banner
            </button>
        </h2>
        <div id="flush-collapse0" class="accordion-collapse collapse"
             aria-labelledby="flush-heading0" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input', [
                           'label' => 'Sub title banner',
                           'name' => 'layout_product_overview__sec0_sub_title_lang_'.$lang,
                           'value' => $layout_product_overview__sec0_sub_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                           'label' => 'Title banner',
                           'name' => 'layout_product_overview__sec0_title_lang_'.$lang,
                           'value' => $layout_product_overview__sec0_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Description banner',
                            'name' => 'layout_product_overview__sec0_description_lang_'.$lang,
                            'value' => $layout_product_overview__sec0_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Background',
                            'name' => 'layout_product_overview__sec0_image_bg_lang_'.$lang,
                            'value' => $layout_product_overview__sec0_image_bg ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Desktop',
                            'name' => 'layout_product_overview__sec0_image_desktop_lang_'.$lang,
                            'value' => $layout_product_overview__sec0_image_desktop ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                             'label' => 'Image Mobile',
                             'name' => 'layout_product_overview__sec0_image_mobile_lang_'.$lang,
                             'value' => $layout_product_overview__sec0_image_mobile ?? '',
                         ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-headingOne">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                Phần #1
            </button>
        </h2>
        <div id="flush-collapseOne" class="accordion-collapse collapse"
             aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-12">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_overview__sec1_description_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_overview__sec1_item1_icon_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item1_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_overview__sec1_item1_title_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item1_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_overview__sec1_item1_description_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item1_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_overview__sec1_item2_icon_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item2_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_overview__sec1_item2_title_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item2_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_overview__sec1_item2_description_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item2_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_overview__sec1_item3_icon_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item3_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_overview__sec1_item3_title_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item3_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_overview__sec1_item3_description_lang_'.$lang,
                             'value' => $layout_product_overview__sec1_item3_description ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-heading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse2" aria-expanded="false" aria-controls="flush-collapse2">
                Phần #2
            </button>
        </h2>
        <div id="flush-collapse2" class="accordion-collapse collapse"
             aria-labelledby="flush-heading2" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-12">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_overview__sec2_description_lang_'.$lang,
                             'value' => $layout_product_overview__sec2_description ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_overview__sec2_title_lang_'.$lang,
                             'value' => $layout_product_overview__sec2_title ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
