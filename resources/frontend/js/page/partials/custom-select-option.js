import jQuery from "jquery";
window.$ = jQuery;

class customSelectOption {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {

            for (const option of document.querySelectorAll(".select-wrapper")) {
                option.addEventListener('click', function() {
                    $('.selected-tuyen-dung').removeClass('open');
                    this.querySelector('.select').classList.toggle('open');
                    this.querySelector('.select').classList.add('click-cus');
                    this.querySelector('.select .select__trigger span').classList.toggle('first');
                })
            }

            for (const option of document.querySelectorAll(".custom-option")) {
                option.addEventListener('click', function() {
                    if (!this.classList.contains('selected')) {
                        this.parentNode.querySelector('.custom-option.selected').classList.remove('selected');
                        this.classList.add('selected');
                        var el = this.closest('.select').querySelector('.select__trigger span');

                        el.textContent = this.textContent;
                        el.classList.remove('first');
                        el.classList.add('yes');

                        // console.log($(this).attr('data-value'));
                        $(this).closest('.select-wrapper').find('option').removeAttr('selected');
                        $(this).closest('.select-wrapper').find('option[value="'+$(this).attr('data-value')+'"]').attr('selected', 'selected')
                    }
                })
            }
            window.addEventListener('click', function(e) {
                const select = document.querySelectorAll('.select');

                if(select !== null ){
                    select.forEach( el => {
                        if (!el.contains(e.target)) {
                            el.classList.remove('open');
                        }
                    });
                }
            });

        });
    }
}

$(() => {
    new customSelectOption();
});
