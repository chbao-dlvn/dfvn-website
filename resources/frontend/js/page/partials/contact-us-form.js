import jQuery from "jquery";
window.$ = jQuery;
import 'jquery-validation'
import * as bootstrap from 'bootstrap'

class _contactUsForm {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {
            const input = document.querySelector("#edit-phone");
            intlTelInput(input, {
                initialCountry: "vn", // Quốc gia mặc định
            });

            let $form = $("#formSupport");
            let $modalToggle = new bootstrap.Modal(document.getElementById('modalSendContactSuccess'), {
                keyboard: false
            })
            $form.validate({
                rules: {
                    full_name: "required",
                    phone: {
                        required: true,
                        digits: true,
                        maxlength: 12,
                        minlength: 9,
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    address: "required",
                    title: "required",
                    content: "required",
                    'g-recaptcha-response': "required",
                },

                messages: {
                    full_name: "Thông tin bắt buộc",
                    phone: {
                        required: "Thông tin bắt buộc",
                        digits: "Sai định dạng số điện thoại",
                        maxlength: 'Sai định dạng số điện thoại',
                        minlength: 'Sai định dạng số điện thoại'
                    },
                    email: {
                        required: "Thông tin bắt buộc",
                        email: 'Sai định dạng email'
                    },
                    address: "Thông tin bắt buộc",
                    title: "Thông tin bắt buộc",
                    content: "Thông tin bắt buộc",
                    'g-recaptcha-response': "Thông tin bắt buộc",
                }
            });

            $form.submit(function(event) {
                var response = grecaptcha.getResponse();
                if (response.length === 0) {
                    event.preventDefault();
                    $("#form-error").text("The answer you entered for the CAPTCHA was not correct.").show();
                    return false;
                } else {
                    $("#form-error").hide();
                }

                event.preventDefault();
                $('form :submit').prop('disabled', true);
                var url = $(this).attr("action");
                let formData = new FormData(this);

                if (!$form.valid()){
                    $('form :submit').prop('disabled', false);
                    return false;
                }
                $("#box-loading").removeClass("d-none");
                $("#box-result").addClass("d-none");
                $modalToggle.show();
                $("#form-error").text("");
                $.ajax({
                    type:'POST',
                    url: url,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: (response) => {
                        $('form :submit').prop('disabled', false);
                        if (response.status === 'success'){
                            this.reset();
                            $("#box-loading").addClass("d-none");
                            $("#box-result").removeClass("d-none");
                            return;
                        }else{
                            $("#form-error").text(response.message).show();
                            $modalToggle.hide();
                            return;
                        }
                        
                    },
                    error: function(response){
                        $("#form-error").text(response.message).show();
                        $modalToggle.hide();
                    }
                });
            });

            //let myModal = document.getElementById('modalSendContactSuccess')
            //myModal.addEventListener('hidden.bs.modal', function (event) {
            //    location.reload();
            //})

            $('#regen-captcha').on('click', function(e){
                e.preventDefault();

                var anchor = $(this);
                var captcha = anchor.prev('img');

                $.ajax({
                    type: "GET",
                    url: '/reset_captcha',
                }).done(function( msg ) {
                    captcha.attr('src', msg);
                });
            });
        });
    }
}

$(() => {
    new _contactUsForm();
});
