@push('styles')
    @vite([
        "resources/frontend/sass/page/partials/_search.scss"
    ])
@endpush
{{-- @include('layouts.common.search-advance') --}}
<div @click="$dispatch('set-title', filter); console.log(filter)" x-data="search" class="search-swap search-in-body" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance" aria-controls="offcanvasTop">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 m-auto">
                <div class="box-search" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-md-flex align-items-center justify-content-between search-child">
                            <div class="input-group group-keyword">
                                <span class="input-group-text" id="lb-keyword"></span>

                                <input type="text" class="form-control input-keyword" placeholder="Xin chào, hôm nay bạn tìm thông tin gì?" id="basic-url"
                                       aria-describedby="lb-keyword">
                                <span class="input-group-text filter virtual-select-label__icon filter-mb d-block d-md-none">
                                    @include('frontend/partials/svg/filter')
                                </span>

                            </div>
                            <div class="input-group group-select group-select-custom virtual-select-label">

                                <div class="d-flex flex-row w-100 justify-content-between align-items-center">
                                    <div class="d-flex flex-row">
                                        <span class="input-group-text filter virtual-select-label__icon">
                                            @include('frontend/partials/svg/filter')
                                        </span>
                                        <span class="virtual-select-label__title">{{ $filter??'Nội dung cần tìm' }}</span>
                                    </div>
                                    @include('frontend/partials/svg/search-arrow-down-icon',['id'=>1])
                                </div>

                                        <div class="dash-line"></div>



                                {{-- <select id="inputSearch" name="search" class="form-select">
                                    <option value="">Nội dung cần tìm</option>
                                    <option value="1">Giải pháp bảo hiểm</option>
                                    <option value="2">Dịch vụ</option>
                                    <option value="3">Việc làm</option>
                                    <option value="4">Tin tức</option>
                                </select> --}}
                            </div>
                        </div>
                        <button class="btn-search input-group-text">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.1875 22.375C18.2616 22.375 22.375 18.2616 22.375 13.1875C22.375 8.11338 18.2616 4 13.1875 4C8.11338 4 4 8.11338 4 13.1875C4 18.2616 8.11338 22.375 13.1875 22.375Z" stroke="#DE181F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.6843 19.6844L25 25.0001" stroke="#DE181F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
{{--        <div class="row r-content-search">--}}
{{--            <div class="col-lg-10 m-auto">--}}
{{--                <div class="box-content-search">--}}
{{--                    <p>chổ này chứa từ khóa gợi ý, top từ khóa và kết quả live search</p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
</div>

@push('scripts')
    @vite([
        'resources/frontend/js/alpinejs@3.x.x.min.js',
    ])
@endpush
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('search', () => ({
            filter: '{{ $filter??'' }}',
        }))
    });
</script>
