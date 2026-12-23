<div class="swap-apply {{ $page_class??'' }}">
    <div class="btn-apply">
        <div class="text">
            <div class="text__block">
                <a class="mr-2" href="https://www.facebook.com/sharer.php?u={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/fb-color')</a>
                <a class="mr-2" href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/in-color')</a>
                <div class="mr-2 zalo-share-button cursor-pointer" data-href="{{ url()->current()}}" data-oaid="3066377449309660018" data-layout="2" data-color="blue" data-customize=true>
                    <a class="custom-social">@include('frontend/partials/svg/zalo-color')</a>
                </div>
                <a class="mr-2 custom-social copy-link position-relative">@include('frontend/partials/svg/link')<span>Đã sao chép</span></a>
            </div>
        </div>

        <div class="icon">
            <lord-icon
                src="{{ url('vendor/lordicon/wired-outline-751-share.json') }}"
                trigger="hover"
                colors="primary:white,secondary:white"
                style="width:30px;height:30px">
            </lord-icon>
        </div>

    </div>
</div>
