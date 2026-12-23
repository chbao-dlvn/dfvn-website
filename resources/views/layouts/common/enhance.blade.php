@if($data['type']  === 'html')
<div class="enhance-block">
    <p>
        Bằng việc tích chọn, Tôi xác nhận đã được Daiichi Life Việt Nam thông báo về việc xử lý dữ liệu cá nhân (DLCN),
        đã đọc và đồng ý cho Daiichi Life Việt Nam được quyền xử lý DLCN của Tôi theo
        <a style="color: #D2A143" class="text-decoration-underline fw-bold" target="_blank" href="https://daiichilife.com.vn/storage/files/1/Legal/Quy%20%C4%91%E1%BB%8Bnh%20b%E1%BA%A3o%20v%E1%BB%87%20v%C3%A0%20x%E1%BB%AD%20l%C3%BD%20D%E1%BB%AF%20li%E1%BB%87u%20c%C3%A1%20nh%C3%A2n%20_%20Phi%C3%AAn%20b%E1%BA%A3n%202%20_%20Dai-ichi%20Life%20Vi%E1%BB%87t%20Nam.pdf">Quy định bảo vệ và xử lý DLCN</a> của Daiichi Life Việt Nam,
        phù hợp với các Mục đích sau đây:
    </p>
    <div class="form-check toggle-custom">
        <label class="form-check-label ms-3 small" for="agree_noidung1">
            Mục đích 1- Định danh và nhận biết Khách hàng và 2- Giao kết Hợp đồng bảo hiểm, trong Quy định bảo vệ và xử lý DLCN;
        </label>
        <input class="form-check-input" type="checkbox" checked name="agree_noidung1" value="1" id="agree_noidung1">

    </div>
    <div class="form-check toggle-custom">
        <label class="form-check-label ms-3 small" for="agree_noidung2">
            Xử lý và cung cấp DLCN của Tôi cho Đại lý bảo hiểm của Daiichi Life Việt Nam <b>trong trường hợp Tôi cần được liên hệ để giới thiệu, tư vấn về giải pháp bảo hiểm phù hợp.</b>
        </label>
        <input class="form-check-input" type="checkbox" checked name="agree_noidung2" value="1" id="agree_noidung2">
    </div>
</div>
@endif
@if($data['type'] === 'alpine' && $data['form'] === 'form_tu_van')
<div class="enhance-block">
    <p>
        Bằng việc tích chọn, Tôi xác nhận đã được Daiichi Life Việt Nam thông báo về việc xử lý dữ liệu cá nhân (DLCN),
        đã đọc và đồng ý cho Daiichi Life Việt Nam được quyền xử lý DLCN của Tôi theo
        <a style="color: #D2A143" class="text-decoration-underline fw-bold" target="_blank" href="https://daiichilife.com.vn/storage/files/1/Legal/Quy%20%C4%91%E1%BB%8Bnh%20b%E1%BA%A3o%20v%E1%BB%87%20v%C3%A0%20x%E1%BB%AD%20l%C3%BD%20D%E1%BB%AF%20li%E1%BB%87u%20c%C3%A1%20nh%C3%A2n%20_%20Phi%C3%AAn%20b%E1%BA%A3n%202%20_%20Dai-ichi%20Life%20Vi%E1%BB%87t%20Nam.pdf">Quy định bảo vệ và xử lý DLCN</a> của Daiichi Life Việt Nam,
        phù hợp với các Mục đích sau đây:
    </p>
    <div class="form-check toggle-custom">
        <input x-model="agree_form_tu_van" class="form-check-input" type="checkbox"
               name="agree_form_tu_van" value="1" id="agree_form_tu_van">
        <label class="form-check-label ms-3 small" for="agree_form_tu_van">
            Mục đích 1- Định danh và nhận biết Khách hàng và 2- Giao kết Hợp đồng bảo hiểm, trong Quy định bảo vệ và xử lý DLCN;
        </label>
    </div>
    <label x-show="(showError && agree_form_tu_van === false)" id="agree_form_tu_van-error" :class="(showError && agree_form_tu_van === false) ? 'show-error':''" class="error ms-5" for="agree_form_tu_van">Thông tin bắt buộc</label>

    <div class="form-check toggle-custom">
        <input x-model="agree_noidung2" class="form-check-input" type="checkbox" name="agree_noidung2" value="1" id="agree_noidung2">
        <label class="form-check-label ms-3 small" for="agree_noidung2">
            Xử lý và cung cấp DLCN của Tôi cho Đại lý bảo hiểm của Daiichi Life Việt Nam <b>trong trường hợp Tôi cần được liên hệ để giới thiệu, tư vấn về giải pháp bảo hiểm phù hợp.</b>
        </label>
    </div>
    <label x-show="(showError && agree_noidung2 === false)" id="agree_noidung2-error" class="error ms-5" for="agree_noidung2">Thông tin bắt buộc</label>

</div>
@endif
@if($data['type'] === 'alpine' && $data['form'] === 'form_bmh')
<div class="enhance-block">
    <p>
        Bằng việc tích chọn, Tôi xác nhận đã được Daiichi Life Việt Nam thông báo về việc xử lý dữ liệu cá nhân (DLCN),
        đã đọc và đồng ý cho Daiichi Life Việt Nam được quyền xử lý DLCN của Tôi theo
        <a style="color: #D2A143" class="text-decoration-underline fw-bold" target="_blank" href="https://daiichilife.com.vn/storage/files/1/Legal/Quy%20%C4%91%E1%BB%8Bnh%20b%E1%BA%A3o%20v%E1%BB%87%20v%C3%A0%20x%E1%BB%AD%20l%C3%BD%20D%E1%BB%AF%20li%E1%BB%87u%20c%C3%A1%20nh%C3%A2n%20_%20Phi%C3%AAn%20b%E1%BA%A3n%202%20_%20Dai-ichi%20Life%20Vi%E1%BB%87t%20Nam.pdf">Quy định bảo vệ và xử lý DLCN</a> của Daiichi Life Việt Nam,
        phù hợp với các Mục đích sau đây:
    </p>
    <div class="form-check toggle-custom">
        <input x-model="agree_form_bmh" class="form-check-input" type="checkbox" name="agree_form_bmh" value="1" id="agree_form_bmh">
        <label class="form-check-label ms-3 small" for="agree_form_bmh">
            Mục đích 1- Định danh và nhận biết Khách hàng và 2- Giao kết Hợp đồng bảo hiểm, trong Quy định bảo vệ và xử lý DLCN;
        </label>
    </div>
    <label x-show="(showError && agree_form_bmh === false)" id="agree_form_bmh-error" class="error ms-5" for="agree_form_bmh">Thông tin bắt buộc</label>

    <div class="form-check toggle-custom">
        <input x-model="agree_noidung2" class="form-check-input" type="checkbox" name="agree_noidung2" value="1" id="agree_noidung2">
        <label class="form-check-label ms-3 small" for="agree_noidung2">
            Xử lý và cung cấp DLCN của Tôi cho Đại lý bảo hiểm của Daiichi Life Việt Nam <b>trong trường hợp Tôi cần được liên hệ để giới thiệu, tư vấn về giải pháp bảo hiểm phù hợp.</b>
        </label>
    </div>
</div>
@endif
