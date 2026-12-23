<!-- Modal -->
<div class="modal fade modal-setting" id="modalSetting-{{$setting[0]['id']}}" style="z-index: 9999"  data-bs-backdrop="static" data-bs-keyboard="false"
     tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-secondary">
            <div class="modal-body bg-white position-relative">
                <button type="button" class="btn-close position-absolute top-2" data-bs-dismiss="modal" aria-label="Close">
                    @include('frontend/partials/svg/close')
                </button>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="card-header">
                            <span class="card-title">Edit Text</span>
                        </div>
                    </div>
                    <form method="post" class="settingFormJs" data-action="{{route("api.setting.update")}}">
                        @method('patch')
                        @csrf
                        <input type="hidden" name="id" value="{{$setting[0]['id']}}">
                        @include('backend.components.form.multiple_lang_setting_form', [
                           'options' => $setting,
                           'id' => $setting[0]['id']

                       ])
                        <script>
                            var lfm = function(id, type, options) {
                                let button = document.getElementsByClassName(id);

                                for(var i = 0; i < button.length; i++) {
                                    (function(index) {
                                        button[index].addEventListener("click", function() {
                                            var route_prefix = (options && options.prefix) ? options.prefix : '/laravel-filemanager';
                                            var target_input = document.getElementById(button[index].getAttribute('data-input'));
                                            var target_preview = document.getElementById(button[index].getAttribute('data-preview'));

                                            window.open(route_prefix + '?type=' + options.type || 'file', 'FileManager', 'width=900,height=600');
                                            window.SetUrl = function (items) {
                                                var file_path = items.map(function (item) {
                                                    return item.url.replace(/^.*\/\/[^\/]+/, '');
                                                }).join(',');

                                                // set the value of the desired input to image url
                                                target_input.value = file_path;
                                                target_input.dispatchEvent(new Event('change'));

                                                // // clear previous preview
                                                // target_preview.innerHtml = '';
                                                //
                                                // // set or change the preview image src
                                                // items.forEach(function (item) {
                                                //     let img = document.createElement('img')
                                                //     img.setAttribute('style', 'height: 5rem')
                                                //     img.setAttribute('src', item.thumb_url)
                                                //     target_preview.appendChild(img);
                                                // });
                                                //
                                                // // trigger change event
                                                // target_preview.dispatchEvent(new Event('change'));
                                            };
                                        })
                                    })(i);
                                }

                            };
                            var route_prefix = "/filemanager";
                            @if ($setting['type'] = "input_file")
                                lfm('lfm', 'file', {prefix: route_prefix, type: 'fileupload'});
                            @else
                                lfm('lfm', 'image', {prefix: route_prefix, type: 'image'});
                            @endif
                            
                        </script>
                        <style>
                            .btn {
                                --bs-btn-padding-x: .75rem;
                                --bs-btn-padding-y: .375rem;
                                --bs-btn-font-family: ;
                                --bs-btn-font-size: 1rem;
                                --bs-btn-font-weight: 400;
                                --bs-btn-line-height: 1.5;
                                --bs-btn-color: #607080;
                                --bs-btn-bg: transparent;
                                --bs-btn-border-width: 1px;
                                --bs-btn-border-color: transparent;
                                --bs-btn-border-radius: .25rem;
                                --bs-btn-box-shadow: inset 0 1px 0 hsla(0, 0%, 100%, .15), 0 1px 1px rgba(0, 0, 0, .075);
                                --bs-btn-disabled-opacity: .65;
                                --bs-btn-focus-box-shadow: 0 0 0 .25rem rgba(var(--bs-btn-focus-shadow-rgb), .5);
                                background-color: var(--bs-btn-bg);
                                border: var(--bs-btn-border-width) solid var(--bs-btn-border-color);
                                border-radius: var(--bs-btn-border-radius);
                                color: var(--bs-btn-color);
                                cursor: pointer;
                                display: inline-block;
                                font-family: var(--bs-btn-font-family);
                                font-size: var(--bs-btn-font-size);
                                font-weight: var(--bs-btn-font-weight);
                                line-height: var(--bs-btn-line-height);
                                padding: var(--bs-btn-padding-y) var(--bs-btn-padding-x);
                                text-align: center;
                                text-decoration: none;
                                transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
                                -webkit-user-select: none;
                                -moz-user-select: none;
                                user-select: none;
                                vertical-align: middle;
                            }
                            .btn-primary {
                                --bs-btn-color: #fff;
                                --bs-btn-bg: #435ebe;
                                --bs-btn-border-color: #435ebe;
                                --bs-btn-hover-color: #fff;
                                --bs-btn-hover-bg: #3950a2;
                                --bs-btn-hover-border-color: #364b98;
                                --bs-btn-focus-shadow-rgb: 95, 118, 200;
                                --bs-btn-active-color: #fff;
                                --bs-btn-active-bg: #364b98;
                                --bs-btn-active-border-color: #32478f;
                                --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, .125);
                                --bs-btn-disabled-color: #fff;
                                --bs-btn-disabled-bg: #435ebe;
                                --bs-btn-disabled-border-color: #435ebe;
                            }
                        </style>
                        <div class="col-xs-12 col-sm-12 col-md-12 text-center mt-2">
                            <button type="submit" class="standard-btn">Submit</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
