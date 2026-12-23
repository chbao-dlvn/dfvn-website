@push('styles')
@endpush

<div  x-data="searchScope" x-init="recommendKeyWord()"  @set-title.window="option_text = $event.detail"
        class="offcanvas offcanvas-top bg-color-3" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasSearchAdvance" aria-labelledby="offcanvasSearchAdvanceLabel">

    <button @click="option_text='Nội dung cần tìm'" type="button" class="btn-close text-reset bg-color-3 svg-black-fill" data-bs-dismiss="offcanvas" data-bs-target="offcanvasSearchAdvance" aria-label="Close">
        @include('frontend/partials/svg/close-advance-search')
    </button>

    {{--  ############## New search advance  ##############--}}
    <div x-on:mousedown.stop="input_focus=false;" class="search-swap" style="overflow-y:auto;padding-bottom:100px;">

        {{-- ######################################################## --}}
        {{-- MOBILE ONLY --}}
        {{-- ######################################################## --}}
        <div class="d-flex d-md-none">
            <div class="advanced-search-box-mobile d-flex flex-column align-items-center">
                <div class="advanced-search-box-mobile__input">
                    <input @keyup.enter= "submitBtn()" x-model="key_word" x-ref="input_key_word" x-on:keyup.debounce.200="search"  type="text" class="" placeholder="Xin chào, hôm nay bạn tìm thông tin gì?" />
                    <div x-on:mousedown.stop="key_word = '' " class="advanced-search-box-mobile__input__clear-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c-9.4 9.4-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47c-9.4-9.4-24.6-9.4-33.9 0z"/></svg>
                    </div>
                </div>

                <div x-on:click="mobile_option_focus = true" class="advanced-search-box-mobile__option-focus">
                    <div class="advanced-search-box-mobile__option-focus__wrapper d-flex align-items-center">
                        <div class="d-flex flex-row align-items-center">
                            @include('frontend/partials/svg/search-arrow-down-gray')
                            <span x-text="option_text">Nội dung cần tìm</span>
                        </div>
                        @include('frontend/partials/svg/search-arrow-up')
                    </div>
                    <div class="dash-line-active"></div>
                </div>

                <div x-show="mobile_option_focus" x-transition.scale x-transition.delay.50ms class="advanced-search-box__option-dropdown mobile">
                    <input x-model="type" type="hidden" class=""/>
                    <ul x-on:click="mobile_option_focus=false;input_focus=true" >
                        <li x-on:click="option_text='Tất cả';type=0;search()">Tất cả</li>
                        <li x-on:click="option_text='Giải pháp bảo hiểm';type=1;search()">Giải pháp bảo hiểm</li>
                        <li x-on:click="option_text='Dịch vụ khách hàng';type=2;search()">Dịch vụ khách hàng</li>
                        <li x-on:click="option_text='Tin tức';type=3;search()">Tin tức</li>
                        <li x-on:click="option_text='Tuyển dụng';type=4;search()">Tuyển dụng</li>
                    </ul>
                </div>

                <button @click="submitBtn()" type="button" class="search-btn">Tìm kiếm</button>

            </div>
        </div>

        {{-- ######################################################## --}}
        {{-- Tablet and Desktop --}}
        {{-- ######################################################## --}}
        <div class="advanced-search-box d-none d-md-flex flex-row justify-content-between align-items-center">

            <div x-on:click = "input_focus=true;option_focus=false; $nextTick(()=>$refs.input_key_word.focus())" class="advanced-search-box__input flex-grow-0">
                <span x-show="key_word.length > 0" class="static_keyword min-text-input" x-text="key_word"></span>
                <span x-show="key_word.length === 0" class="static_keyword">Xin chào, hôm nay bạn tìm thông tin gì?</span>
                <div class="dash-line"></div>
            </div>
            <div x-on:click="option_focus=true;input_focus=false" class="advanced-search-box__option flex-grow-1">
                <div class="d-flex flex-row justify-content-between align-items-center">
                    <div class="d-flex flex-row justify-content-start align-items-center">
                        @include('frontend/partials/svg/filter')
                        <span x-text="option_text" class="static_option"></span>
                    </div>
                    @include('frontend/partials/svg/search-arrow-down-icon')
                </div>
                <div class="dash-line"></div>
            </div>

            <div x-on:mousedown.stop x-show="input_focus" x-transition.opacity class="advanced-search-box__input-focus">
                <input @keyup.enter= "submitBtn()" x-bind:value="key_word" x-model="key_word" x-ref="input_key_word" x-on:keyup.debounce.200="search"  type="text" class="" placeholder="Nhập từ khoá bạn muốn tìm kiếm" />
                <div x-on:mousedown.stop="key_word = '' " class="advanced-search-box__input-focus__clear-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c-9.4 9.4-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47c-9.4-9.4-24.6-9.4-33.9 0z"/></svg>
                </div>
            </div>

            <div x-show="option_focus" x-transition.opacity class="advanced-search-box__option-focus">
                <div class="advanced-search-box__option-focus__wrapper">
                    <div class="d-flex flex-row align-items-center">
                        @include('frontend/partials/svg/search-arrow-down-gray')
                        <span>Nội dung cần tìm</span>
                    </div>
                    @include('frontend/partials/svg/search-arrow-down-icon')
                </div>
                <div class="dash-line-active"></div>
            </div>
            <div x-show="option_focus" x-transition.scale x-transition.delay.50ms class="advanced-search-box__option-dropdown">
                <input x-model="option_text" type="hidden" class=""/>
                <ul x-on:click="option_focus=false;input_focus=true">
                    <li x-on:click="option_text='Tất cả';type=0;search()">Tất cả</li>
                    <li x-on:click="option_text='Giải pháp bảo hiểm';type=1;search()">Giải pháp bảo hiểm</li>
                    <li x-on:click="option_text='Dịch vụ khách hàng';type=2;search()">Dịch vụ khách hàng</li>
                    <li x-on:click="option_text='Tin tức';type=3;search()">Tin tức</li>
                    <li x-on:click="option_text='Tuyển dụng';type=4;search()">Tuyển dụng</li>
                </ul>
            </div>

            <button @click="submitBtn()" class="btn-search input-group-text">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.1875 22.375C18.2616 22.375 22.375 18.2616 22.375 13.1875C22.375 8.11338 18.2616 4 13.1875 4C8.11338 4 4 8.11338 4 13.1875C4 18.2616 8.11338 22.375 13.1875 22.375Z" stroke="#DE181F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M19.6843 19.6844L25 25.0001" stroke="#DE181F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>

        </div>

        <div class="box-search-result">

            <div class="row">
                <div class="col-sm-6">

                    <div class="recent-keyword">
                        <p x-show=" results && results.length !== 0 " recent-keyword__title m-0>Có phải bạn muốn tìm về</p>
                        <p x-show=" results && results.length === 0 " class="recent-keyword__title m-0">Tìm kiếm của bạn gần đây</p>

                        <ul class="recent-keyword__list p-0" x-show=" results && resultsSuggest.length == 0 && results.length == 0 ">
                                @foreach(array_slice(getSearchSession(request()), 0 , 2) as $key => $val)
                                    <li><a class="cursor-pointer" x-on:click="key_word = '{{$val}}';search()">@include('frontend/partials/svg/search-menu'){{$val}}</a></li>
                                @endforeach
                        </ul>

                        <ul class="recent-keyword__list p-0" x-show=" results && results.length == 0 ">
                            <template x-for="result in resultsSuggest" x-key="result.id">
                                <li>
                                    <a target="_blank" x-bind:href="result.value">
                                        <p>@include('frontend/partials/svg/search-menu')<span x-html="result.name"></span></p>
                                    </a>
                                </li>
                            </template>
                        </ul>

                        <ul class="recent-keyword__list p-0" x-show=" results && results.length > 0 ">
                            <template x-for="result in results" x-key="result.id">
                                <li>
                                    <a class="d-flex align-items-center grid-gap" target="_blank" x-bind:href="result.link">
                                        <img x-show=" result.img && result.img.length > 0 "  x-bind:src="result.img" class="img-fluid" />
                                        <span class="min-text ml-1" x-html="result.name"></span>
                                    </a>
                                </li>
                            </template>
                        </ul>
                    </div>


                </div>
                <div class="col-sm-6">
                    <div class="suggest-keyword">
                        <p class="suggest-keyword__title m-0">Bạn có thể quan tâm:</p>

                        <div class="suggest-keyword__grid">

                            <template x-for="keyword in resultsRecommendKeyWord">
                                <a :class="keyword == '{{$keywordOrgin ?? ''}}' ? 'suggest-keyword__grid__item__active' : ''" class="suggest-keyword__grid__item"  x-on:click="activeClass($event);key_word = keyword;input_focus=true;option_focus=false;search()" href="#" x-text="keyword"></a>
                            </template>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')

    @vite([
        'resources/frontend/js/alpinejs@3.x.x.min.js',
    ])

    <script>

        const myOffcanvas = document.getElementById('offcanvasSearchAdvance')
        myOffcanvas.addEventListener('show.bs.offcanvas', event => {
            document.body.classList.toggle('search-off-canvas-toggle');
        });

        myOffcanvas.addEventListener('hidden.bs.offcanvas', event => {
            document.body.classList.toggle('search-off-canvas-toggle');
        });

        document.addEventListener('alpine:init', () => {
            Alpine.data('searchScope', () => ({
                input_focus: {{isset($keyword) ? 'true' : 'false'}} ,
                option_focus: false,
                mobile_option_focus: false ,
                redirect: '',
                key_word: '{{isset($keywordOrgin) ? $keywordOrgin : null }}'.replace(/&quot;/g,'"').replace(/&#039;/g,'"') ,
                type: {{isset($type) && $type  > 0 ? $type : 0}} ,
                option_text : '{{isset($option_text) && !empty($option_text) ? $option_text : 'Nội dung cần tìm' }}',
                results:[],
                resultsSuggest:[],
                resultsRecommendKeyWord:[],
                activeClass(e){
                    var elems = document.querySelectorAll(".suggest-keyword__grid__item__active");

                    [].forEach.call(elems, function(el) {
                        el.classList.remove("suggest-keyword__grid__item__active");
                    });

                    e.target.className += " suggest-keyword__grid__item__active";

                },
                search(){
                    if(this.key_word .length > 255)
                        return alert("Vui lòng tìm kiếm không vượt quá 255 ký tự!");

                    // this.key_word = this.key_word.replace(/\&/g, '&amp;').replace(/\</g, '').replace(/\>/g, '');

                    fetch(`/api/search`,{
                            method: "POST",
                            credentials: "same-origin",
                            body: JSON.stringify({keyword: this.key_word, type: this.type, '_token':'{{ csrf_token() }}'}),
                            headers: {
                                "Content-Type": "application/json",
                                "X-Csrf-Token": '{{ csrf_token() }}'
                            },
                        })
                            .then(response => response.json())
                            .then(response => {
                                this.results = response['data']
                                this.resultsSuggest = response['dataSuggest']
                                this.redirect =  response['redirect']
                            })

                },
                recommendKeyWord(){
                    fetch(`/api/recommend-keyword`,{
                        method: "GET",
                        credentials: "same-origin",
                        headers: {
                            "Content-Type": "application/json",
                            "X-Csrf-Token": '{{ csrf_token() }}'
                        },
                    })
                        .then(response => response.json())
                        .then(response => {
                            this.resultsRecommendKeyWord = response['data']
                        })

                },
                submitBtn(){
                    if(this.key_word .length > 255)
                        return alert("Vui lòng tìm kiếm không vượt quá 255 ký tự!");

                    // this.key_word = this.key_word.replace(/\&/g, '&amp;').replace(/\</g, '').replace(/\>/g, '');

                    setTimeout(() => {
                            window.location.href = this.redirect;
                        }, "1000");

                }
            }))
        })



    </script>

@endpush
