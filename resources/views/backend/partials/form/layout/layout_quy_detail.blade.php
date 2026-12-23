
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
                           'label' => 'Title banner',
                           'name' => 'layout_quy_detail__sec0_title_lang_'.$lang,
                           'value' => $layout_quy_detail__sec0_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Description banner',
                            'name' => 'layout_quy_detail__sec0_description_lang_'.$lang,
                            'value' => $layout_quy_detail__sec0_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Background',
                            'name' => 'layout_quy_detail__sec0_image_bg_lang_'.$lang,
                            'value' => $layout_quy_detail__sec0_image_bg ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Desktop',
                            'name' => 'layout_quy_detail__sec0_image_desktop_lang_'.$lang,
                            'value' => $layout_quy_detail__sec0_image_desktop ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                             'label' => 'Image Mobile',
                             'name' => 'layout_quy_detail__sec0_image_mobile_lang_'.$lang,
                             'value' => $layout_quy_detail__sec0_image_mobile ?? '',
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
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Hình trái',
                            'name' => 'layout_quy_detail__sec1_image_lang_'.$lang,
                             'value' => $layout_quy_detail__sec1_image ?? '',
                        ])
                    </div>
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả 1',
                            'name' => 'layout_quy_detail__sec1_description1_lang_'.$lang,
                             'value' => $layout_quy_detail__sec1_description1 ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả 2',
                            'name' => 'layout_quy_detail__sec1_description2_lang_'.$lang,
                             'value' => $layout_quy_detail__sec1_description2 ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-heading2">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"--}}
{{--                    data-bs-target="#flush-collapse2" aria-expanded="false" aria-controls="flush-collapse2">--}}
{{--                Phần # (title của các section)--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapse2" class="accordion-collapse collapse"--}}
{{--             aria-labelledby="flush-heading2" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-12">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title section 2(list)',--}}
{{--                            'name' => 'layout_quy_detail__sec2_title_lang_'.$lang,--}}
{{--                            'value' => $layout_quy_detail__sec2_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title section 3(chart)',--}}
{{--                            'name' => 'layout_quy_detail__sec3_title_lang_'.$lang,--}}
{{--                            'value' => $layout_quy_detail__sec3_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title section 4(báo cáo theo năm)',--}}
{{--                            'name' => 'layout_quy_detail__sec4_title_lang_'.$lang,--}}
{{--                            'value' => $layout_quy_detail__sec4_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả section 4(báo cáo theo năm)',--}}
{{--                            'name' => 'layout_quy_detail__sec4_description_lang_'.$lang,--}}
{{--                            'value' => $layout_quy_detail__sec4_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
</div>
