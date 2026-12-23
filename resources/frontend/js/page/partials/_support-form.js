import jQuery from "jquery";
window.$ = jQuery;
import 'jquery-validation'
import * as bootstrap from 'bootstrap'

class _supportForm {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {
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
                        maxlength: 10,
                        minlength: 10,
                    },
                    email: {
                        email: true
                    },
                    address: "required",
                    agree_noidung1: "required",
                    agree_noidung2: "required",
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
                        email: 'Sai định dạng email'
                    },
                    address: "Thông tin bắt buộc",
                    agree_noidung1: "Thông tin bắt buộc",
                    agree_noidung2: "Thông tin bắt buộc",
                }
            });

            $form.submit(function(event) {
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
                        }

                        return alert(response.message);
                    },
                    error: function(response){
                        alert(response.message)
                    }
                });


            });
            let myModal = document.getElementById('modalSendContactSuccess')
            myModal.addEventListener('hidden.bs.modal', function (event) {
                location.reload();
            })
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
    new _supportForm();
});
