{{--<div class="accordion accordion-flush" id="accordionFlushExample">--}}
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-headingOne">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"--}}
{{--                    data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">--}}
{{--                Phần #1--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapseOne" class="accordion-collapse collapse"--}}
{{--             aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Description',--}}
{{--                            'name' => 'layout_homepage__sec1_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                        'label' => 'Title',--}}
{{--                        'name' => 'layout_homepage__sec1_title_lang_'.$lang,--}}
{{--                        'value' => $layout_homepage__sec1_title ?? '',--}}
{{--                    ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Xem thêm',--}}
{{--                            'name' => 'layout_homepage__sec1_btn_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec1_btn ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Linkto',--}}
{{--                            'name' => 'layout_homepage__sec1_btn_linkto_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec1_btn_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <p>Danh sách</p>--}}
{{--                    <div class="col-lg-3 card border p-1">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề nhỏ',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_small_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_small_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Chi tiết (cách nhau bằng ",")',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec1_item1_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item1_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3 card border p-1">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề nhỏ',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_small_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_small_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Chi tiết (cách nhau bằng ",")',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec1_item2_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item2_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3 card border p-1">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề nhỏ',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_small_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_small_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Chi tiết (cách nhau bằng ",")',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec1_item3_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item3_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3 card border p-1">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề nhỏ',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_small_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_small_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Chi tiết (cách nhau bằng ",")',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec1_item4_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item4_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3 card border p-1">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề nhỏ',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_small_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_small_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Chi tiết (cách nhau bằng ",")',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec1_item5_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec1_item5_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-headingTwo">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">--}}
{{--                Phần #2--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec2_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec2_title_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec2_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Xem thêm',--}}
{{--                            'name' => 'layout_homepage__sec2_btn_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec2_btn ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Linkto',--}}
{{--                            'name' => 'layout_homepage__sec2_btn_linkto_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec2_btn_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <p>Danh sách</p>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Đường dẫn Icon',--}}
{{--                            'name' => 'layout_homepage__sec2_item1_icon_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item1_icon ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title',--}}
{{--                            'name' => 'layout_homepage__sec2_item1_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item1_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Đường dẫn Icon',--}}
{{--                            'name' => 'layout_homepage__sec2_item2_icon_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item2_icon ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title',--}}
{{--                            'name' => 'layout_homepage__sec2_item2_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item2_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Đường dẫn Icon',--}}
{{--                            'name' => 'layout_homepage__sec2_item3_icon_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item3_icon ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title',--}}
{{--                            'name' => 'layout_homepage__sec2_item3_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item3_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Đường dẫn Icon',--}}
{{--                            'name' => 'layout_homepage__sec2_item4_icon_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item4_icon ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Title',--}}
{{--                            'name' => 'layout_homepage__sec2_item4_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec2_item4_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-headingThree">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">--}}
{{--                Phần #3--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec3_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec3_title_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec3_title ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                           'label' => 'Mô tả 2',--}}
{{--                           'name' => 'layout_homepage__sec3_description2_lang_'.$lang,--}}
{{--                           'value' => $layout_homepage__sec3_description2 ?? '',--}}
{{--                       ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <p>Danh sách</p>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec3_item1_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item1_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec3_item1_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item1_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec3_item2_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item2_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec3_item2_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item2_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec3_item3_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item3_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec3_item3_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item3_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-3">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec3_item4_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item4_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec3_item4_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec3_item4_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-heading4">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapse4">--}}
{{--                Phần #4--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapse4" class="accordion-collapse collapse" aria-labelledby="flush-heading4" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Description',--}}
{{--                            'name' => 'layout_homepage__sec4_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                        'label' => 'Title',--}}
{{--                        'name' => 'layout_homepage__sec4_title_lang_'.$lang,--}}
{{--                        'value' => $layout_homepage__sec4_title ?? '',--}}
{{--                    ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Xem thêm',--}}
{{--                            'name' => 'layout_homepage__sec4_btn_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec4_btn ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Linkto',--}}
{{--                            'name' => 'layout_homepage__sec4_btn_linkto_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec4_btn_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <p>Danh sách</p>--}}
{{--                    <div class="col-lg-4 ">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec4_item1_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item1_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Mô tả',--}}
{{--                            'name' => 'layout_homepage__sec4_item1_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item1_description ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Text link',--}}
{{--                            'name' => 'layout_homepage__sec4_item1_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item1_text_link ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Trang chi tiết',--}}
{{--                            'name' => 'layout_homepage__sec4_item1_linkto_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item1_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4 ">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec4_item2_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item2_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec4_item2_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item2_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec4_item2_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item2_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec4_item2_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item2_text_link ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4 ">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec4_item3_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item3_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec4_item3_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item3_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec4_item3_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item3_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec4_item3_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec4_item3_text_link ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="accordion-item">--}}
{{--        <h2 class="accordion-header" id="flush-heading5">--}}
{{--            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">--}}
{{--                Phần #5--}}
{{--            </button>--}}
{{--        </h2>--}}
{{--        <div id="flush-collapse5" class="accordion-collapse collapse" aria-labelledby="flush-heading5" data-bs-parent="#accordionFlushExample">--}}
{{--            <div class="accordion-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Description',--}}
{{--                            'name' => 'layout_homepage__sec5_description_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_description ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                        'label' => 'Title',--}}
{{--                        'name' => 'layout_homepage__sec5_title_lang_'.$lang,--}}
{{--                        'value' => $layout_homepage__sec5_title ?? '',--}}
{{--                    ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-4">--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Xem thêm',--}}
{{--                            'name' => 'layout_homepage__sec5_btn_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec5_btn ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Nút Linkto',--}}
{{--                            'name' => 'layout_homepage__sec5_btn_linkto_lang_'.$lang,--}}
{{--                            'value' => $layout_homepage__sec5_btn_linkto ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <p>Danh sách</p>--}}
{{--                    <div class="col-lg-4 ">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec5_item1_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item1_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec5_item1_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item1_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec5_item1_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item1_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec5_item1_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item1_text_link ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                    <div class="col-lg-8 ">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec5_item2_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item2_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec5_item2_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item2_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec5_item2_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item2_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec5_item2_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item2_text_link ?? '',--}}
{{--                        ])--}}
{{--                        <hr class="mt-3 mb-3">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec5_item3_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item3_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec5_item3_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item3_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec5_item3_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item3_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec5_item3_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item3_text_link ?? '',--}}
{{--                        ])--}}
{{--                        <hr class="mt-3 mb-3">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec5_item4_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item4_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec5_item4_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item4_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec5_item4_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item4_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec5_item4_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item4_text_link ?? '',--}}
{{--                        ])--}}
{{--                        <hr class="mt-3 mb-3">--}}
{{--                        @include('backend.components.form.render_form.input_image', [--}}
{{--                            'label' => 'Hình ảnh',--}}
{{--                            'name' => 'layout_homepage__sec5_item5_image_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item5_image ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Danh mục',--}}
{{--                            'name' => 'layout_homepage__sec5_item5_cate_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item5_cate ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Tiêu đề',--}}
{{--                            'name' => 'layout_homepage__sec5_item5_main_title_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item5_main_title ?? '',--}}
{{--                        ])--}}
{{--                        @include('backend.components.form.render_form.input', [--}}
{{--                            'label' => 'Ngày đăng',--}}
{{--                            'name' => 'layout_homepage__sec5_item5_text_link_lang_'.$lang,--}}
{{--                             'value' => $layout_homepage__sec5_item5_text_link ?? '',--}}
{{--                        ])--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}
