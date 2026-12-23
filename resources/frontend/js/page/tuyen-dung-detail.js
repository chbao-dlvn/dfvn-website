import jQuery from "jquery";
window.$ = jQuery;
import 'jquery-validation'
import * as bootstrap from "bootstrap";

class tuyenDungDetail {
    constructor() {
        this._init();
        let $modalToggle = new bootstrap.Modal(document.getElementById('modalSendContactSuccess'), {
            keyboard: false
        })
        $("#formNopHS").validate({
            rules: {
                name: "required",
                phone: {
                    required: true,
                    digits: true,
                    maxlength: 10,
                    minlength: 10,
                },
                email: {
                    required: true,
                    email: true
                },
                job: "required",
                agree: "required",
            },

            messages: {
                name: "Thông tin bắt buộc",
                phone: {
                    required: "Thông tin bắt buộc",
                    digits: "Sai định dạng số điện thoại",
                    maxlength: 'Sai định dạng số điện thoại',
                    minlength: 'Sai định dạng số điện thoại'
                },
                email: {
                    required: 'Thông tin bắt buộc',
                    email: 'Sai định dạng email'
                },
                job: "Thông tin bắt buộc",
                agree: "Thông tin bắt buộc",
            },

            submitHandler: function(form , event) {
                event.preventDefault();
                $('form :submit').prop('disabled', true);
                $.ajax({
                    url: '/api/form-career',
                    type: 'POST',
                    data: new FormData(form),
                    success: function (data) {
                        if(data.status  === 'success'){
                            return $modalToggle.show();
                            //return location.reload();
                        }
                        $('form :submit').prop('disabled', false);
                        return alert(data.mss);
                    },
                    error: function(response){
                        alert(response.message)
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }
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

    }

    _init() {
        $(document).ready(function () {
            $("input:file").change(function (){
                var fileName = $(this).get(0).files[0].name;
                $(".file-name").removeClass('d-none').text(fileName);
            });
            $('.copy-link').click(function () {
                var inputc = document.body.appendChild(document.createElement("input"));
                inputc.value = window.location.href;
                inputc.select();
                document.execCommand('copy');
                inputc.parentNode.removeChild(inputc);
                $(this).find('span').css('display', 'block');

                setTimeout(function () {
                    $('.copy-link span').css('display', 'none')
                },1500)
            })
        });
    }
}

$(() => {
    new tuyenDungDetail();
});
