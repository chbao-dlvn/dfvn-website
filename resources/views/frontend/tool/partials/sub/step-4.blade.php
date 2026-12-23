<section class="step-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="m-auto box-calculate">
                    <div x-show="step2 === 'pu-tuvan'" class="box-body-popup text-center" x-transition>
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid img-success radius-24 my-3"
                             src="{{ Vite::asset('resources/frontend/images/common/contact.png') }}"/>
                        <p class="title">Thông tin được gửi <br> thành công !</p>
                        <p class="desc">Cảm ơn Quý khách đã gửi yêu cầu liên hệ!</p>
                        <a class="text-center btn-toHome" href="/">Về lại trang chủ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
