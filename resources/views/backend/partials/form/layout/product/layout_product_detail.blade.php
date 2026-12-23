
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
                            'name' => 'layout_product_detail__sec0_sup_title_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_sup_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Title banner',
                            'name' => 'layout_product_detail__sec0_title_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Description banner',
                            'name' => 'layout_product_detail__sec0_description_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_description ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Text link banner',
                            'name' => 'layout_product_detail__sec0_text_link_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_text_link ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link',
                            'name' => 'layout_product_detail__sec0_link_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_link ?? '',
                        ])
                    </div>
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Background',
                            'name' => 'layout_product_detail__sec0_image_bg_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_image_bg ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Image Desktop',
                            'name' => 'layout_product_detail__sec0_image_desktop_lang_'.$lang,
                            'value' => $layout_product_detail__sec0_image_desktop ?? '',
                        ])

                        @include('backend.components.form.render_form.input_image', [
                             'label' => 'Image Mobile',
                             'name' => 'layout_product_detail__sec0_image_mobile_lang_'.$lang,
                             'value' => $layout_product_detail__sec0_image_mobile ?? '',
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
                            'label' => 'Hình bên trái',
                            'name' => 'layout_product_detail__sec1_image_lang_'.$lang,
                             'value' => $layout_product_detail__sec1_image ?? '',
                        ])
                    </div>
                    <div class="col-lg-6">
                        @include('backend.components.form.render_form.textarea', [
                            'label' => 'Text 1',
                            'name' => 'layout_product_detail__sec1_text1_lang_'.$lang,
                            'value' => $layout_product_detail__sec1_text1 ?? '',
                        ])

                        @include('backend.components.form.render_form.textarea', [
                            'label' => 'Text 2',
                            'name' => 'layout_product_detail__sec1_text2_lang_'.$lang,
                            'value' => $layout_product_detail__sec1_text2 ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                Phần #2
            </button>
        </h2>
        <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-12">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Hình chương trình khuyến mại (desktop)',
                            'name' => 'layout_product_detail__sec2_promotion_lang_'.$lang,
                            'value' => $layout_product_detail__sec2_promotion ?? '',
                        ])
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Hình chương trình khuyến mại (mobile)',
                            'name' => 'layout_product_detail__sec2_promotion_mobile_lang_'.$lang,
                            'value' => $layout_product_detail__sec2_promotion_mobile ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                Phần #3
            </button>
        </h2>
        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-12">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_description ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_title_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_title ?? '',
                        ])
                    </div>
                </div>
                <div class="row">
                    <label class="mt-3 text-info">Danh sách</label>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item1_icon_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item1_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item1_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item1_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item1_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item1_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item2_icon_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item2_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item2_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item2_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item2_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item2_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item3_icon_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item3_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item3_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item3_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item3_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item3_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item4_icon_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_item4_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item4_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item4_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item4_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item4_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item5_icon_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_item5_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item5_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item5_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item5_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item5_description ?? '',
                        ])
                    </div>
                    <div class="col-lg-4 p-2 border bg-light text-dark">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Icon (upload file json)',
                            'name' => 'layout_product_detail__sec3_item6_icon_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_item6_icon ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề',
                            'name' => 'layout_product_detail__sec3_item6_title_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item6_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả',
                            'name' => 'layout_product_detail__sec3_item6_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec3_item6_description ?? '',
                        ])
                    </div>
                </div>
                <div class="row">
                    <label class="mt-3 text-info">Link bên dưới</label>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link 1',
                            'name' => 'layout_product_detail__sec3_link1_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_link1 ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link to 1',
                            'name' => 'layout_product_detail__sec3_linkto1_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_linkto1 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link 2',
                            'name' => 'layout_product_detail__sec3_link2_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_link2 ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link to 2',
                            'name' => 'layout_product_detail__sec3_linkto2_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_linkto2 ?? '',
                        ])
                    </div>

                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link 3',
                            'name' => 'layout_product_detail__sec3_link3_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_link3 ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Link to 3',
                            'name' => 'layout_product_detail__sec3_linkto3_lang_'.$lang,
                            'value' => $layout_product_detail__sec3_linkto3 ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-heading4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapse4">
                Phần #4
            </button>
        </h2>
        <div id="flush-collapse4" class="accordion-collapse collapse" aria-labelledby="flush-heading4" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-12">
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Tiêu đề sản phẩm mua kèm',
                            'name' => 'layout_product_detail__sec4_title_lang_'.$lang,
                            'value' => $layout_product_detail__sec4_title ?? '',
                        ])
                        @include('backend.components.form.render_form.input', [
                            'label' => 'Mô tả sản phẩm mua kèm',
                            'name' => 'layout_product_detail__sec4_description_lang_'.$lang,
                             'value' => $layout_product_detail__sec4_description ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-heading5">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">
                Phần #5 (kênh phân phối)
            </button>
        </h2>
        <div id="flush-collapse5" class="accordion-collapse collapse" aria-labelledby="flush-heading5" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <div class="row">
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 1',
                            'name' => 'layout_product_detail__sec5_slide1_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide1 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 2',
                            'name' => 'layout_product_detail__sec5_slide2_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide2 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 3',
                            'name' => 'layout_product_detail__sec5_slide3_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide3 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 4',
                            'name' => 'layout_product_detail__sec5_slide4_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide4 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 5',
                            'name' => 'layout_product_detail__sec5_slide5_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide5 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 6',
                            'name' => 'layout_product_detail__sec5_slide6_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide6 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 7',
                            'name' => 'layout_product_detail__sec5_slide7_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide7 ?? '',
                        ])
                    </div>
                    <div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 8',
                            'name' => 'layout_product_detail__sec5_slide8_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide8 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 9',
                            'name' => 'layout_product_detail__sec5_slide9_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide9 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 10',
                            'name' => 'layout_product_detail__sec5_slide10_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide10 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 11',
                            'name' => 'layout_product_detail__sec5_slide11_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide11 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 12',
                            'name' => 'layout_product_detail__sec5_slide12_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide12 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 13',
                            'name' => 'layout_product_detail__sec5_slide13_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide13 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 14',
                            'name' => 'layout_product_detail__sec5_slide14_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide14 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 15',
                            'name' => 'layout_product_detail__sec5_slide15_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide15 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 16',
                            'name' => 'layout_product_detail__sec5_slide16_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide16 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 17',
                            'name' => 'layout_product_detail__sec5_slide17_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide17 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 18',
                            'name' => 'layout_product_detail__sec5_slide18_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide18 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 19',
                            'name' => 'layout_product_detail__sec5_slide19_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide19 ?? '',
                        ])
                    </div><div class="col-lg-4">
                        @include('backend.components.form.render_form.input_image', [
                            'label' => 'Upload image 20',
                            'name' => 'layout_product_detail__sec5_slide20_lang_'.$lang,
                            'value' => $layout_product_detail__sec5_slide20 ?? '',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
