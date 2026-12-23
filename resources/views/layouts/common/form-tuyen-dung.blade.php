<div id="form-nop-ho-so" class="support-form">
    <form class="support-form__input flex-grow-1" id="formNopHS" method="post" enctype="multipart/form-data">
        <input type="hidden" id="_token" name="_token" value="{{csrf_token()}}">
        <input type="hidden" id="id_career" name="id_career" value="{{isset($id) ? $id : 0}}">
        <h2 class="text-center form-tuyen-dung-title">Nộp hồ sơ</h2>

        @csrf
        <div class="mb-3 mb-lg-4 input-container">
            <label for="name" class="label">Nhập họ và tên của bạn</label>
            <input type="text" id="name" name="name" class="form-control input-custom" placeholder="Nhập họ và tên của bạn *">
            <input type="hidden" name="current_url" class="form-control input-custom" value="{{ url()->full() }}" placeholder="current url">

        </div>
        <div class="mb-3 mb-lg-4 input-container">
            <label for="phone" class="label">Số điện thoại</label>
            <input type="tel" name="phone" class="form-control input-custom" id="phone" placeholder="Số điện thoại *">
        </div>
        <div class="mb-3 mb-lg-4 input-container">
            <label for="mail" class="label">E-mail</label>
            <input type="email" class="form-control input-custom" name="email" id="mail" placeholder="E-mail">
        </div>
        <div class="mb-3 mb-lg-4 input-container">
            <label for="mail" class="label">Vị trí ứng tuyển *</label>
            <input type="text" class="form-control input-custom" name="job" id="job" value="{{ $title }}" placeholder="Công việc *">
        </div>
        <div class=" input-container">
            <label for="desc" class="label">Ghi chú</label>
            <textarea class="form-control input-custom" name="description" id="desc" rows="3" placeholder="Ghi chú"></textarea>
        </div>

        <div class="swap-upload">
            <label for="upload">
                <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.75 16.25V20.5833C22.75 21.158 22.5217 21.7091 22.1154 22.1154C21.7091 22.5217 21.158 22.75 20.5833 22.75H5.41667C4.84203 22.75 4.29093 22.5217 3.8846 22.1154C3.47827 21.7091 3.25 21.158 3.25 20.5833V16.25" stroke="#F4F6FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M18.4167 8.66667L13 3.25L7.58337 8.66667" stroke="#F4F6FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13 3.25V16.25" stroke="#F4F6FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </label>
            <input class="custom-file-input d-none" name="file" id="upload" type="file">
            <p class="file-name d-none">abc.docx</p>
            <p class="lb">Tải lên hồ sơ của bạn</p>
            <p class="font-italic">(xlsx,doc,docx,pdf,png =<5MB)</p>
        </div>

        <div class="input-container mt-3 d-flex justify-content-center">
            <div class="g-recaptcha" id="feedback-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY')  }}"></div>
        </div>

        <div class="form-check mt-3">
            <input class="form-check-input" name="agree" type="checkbox" value="" id="flexCheckChecked">
            <label class="form-check-label min-div" for="flexCheckChecked">
                Tôi đồng ý rằng Công ty TNHH Bảo hiểm Nhân thọ Dai ichi Việt Nam (“DLVN”) được sử dụng tất cả các thông tin, dữ liệu cá nhân của tôi đã cung cấp để thực hiện xử lý nghiệp vụ tuyển dụng cho toàn mạng lưới vận hành kinh doanh hiện tại và tương lai của Công ty bao gồm trụ sở chính, các chi nhánh/ văn phòng đại diện/ địa điểm kinh doanh, các văn phòng tổng đại lý của Công ty trong vòng 03 năm kể từ thời điểm tôi ký văn bản này hoặc cho đến khi tôi có yêu cầu rút lại sự đồng ý
            </label>
        </div>


        <div class="d-flex">
            <input type="submit" value="Ứng tuyển ngay" class="submit-tuyen-dung standard-outline-btn rounded-pill">
        </div>
    </form>
</div>

<!-- Modal -->
<div class="modal fade" id="modalSendContactSuccess" data-bs-backdrop="static" data-bs-keyboard="false"
     tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-24">
            <div class="modal-body position-relative text-center">
                <button type="button" class="d-none btn-close position-absolute bg-transparent border-0" data-bs-dismiss="modal" aria-label="Close">@include('frontend/partials/svg/close')</button>

                <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid img-success"
                     src="{{ Vite::asset('resources/frontend/images/common/contact.png') }}"/>
                <p class="title-popup">Thông tin được gửi<br>thành công !</p>
                <p class="desc-popup">Cảm ơn bạn đã gởi hồ sơ ứng tuyển!</p>
                <a href="{{ route('frontend.home') }}" class="btn-link">Về lại trang chủ</a>
            </div>
        </div>
    </div>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
