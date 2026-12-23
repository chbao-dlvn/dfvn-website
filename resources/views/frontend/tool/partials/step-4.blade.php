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
                    <div x-show="step2 === 'pu-bangmh'" class="box-body-popup text-center" x-transition>
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" alt="{{ config('global.alt_default') }}" class="img-fluid "
                             src="{{ Vite::asset('resources/frontend/images/tool/img-popup.png') }}"/>

                        <p class="title">Thật tuyệt! Bạn đã kiên trì trong từng <br class="d-none d-md-block">
                            "nếp gấp" và thành công gửi đi <br class="d-none d-md-block">
                            "cánh hạc" của riêng mình.</p>
                        <p class="desc">Trong 24h tới, bộ phận chăm sóc khách hàng<br class="d-none d-md-block">
                            của chúng tôi sẽ liên hệ và tư vấn để giúp<br class="d-none d-md-block">
                            bạn từng bước hiện thực hóa<br class="d-none d-md-block">
                            ước mơ của mình nhé!</p>
                        <a class="text-center btn-toHome" href="/">Về lại trang chủ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
