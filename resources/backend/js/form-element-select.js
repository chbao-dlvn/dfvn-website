import jQuery from "jquery";
window.$ = jQuery;

import Choices from 'choices.js';
import flatpickr from "flatpickr";
import '../css/flatpickr.css'
import { Vietnamese } from "flatpickr/dist/l10n/vn.js"

let choices = document.querySelectorAll('.choices');

flatpickr(".datetime-picker",{
    enableTime: true,
    time_24hr: true,
    dateFormat: "Y-m-d H:i:S",
    locale: Vietnamese
});

if(choices){
    let initChoice;
    for(let i=0; i<choices.length;i++) {
        if (choices[i].classList.contains("multiple-remove")) {
            initChoice = new Choices(choices[i],
                {
                    delimiter: ',',
                    editItems: true,
                    maxItemCount: -1,
                    removeItemButton: true,
                    shouldSort: false,
                });
        }else{
            initChoice = new Choices(choices[i],
                {
                    shouldSort: false,
                });
        }
    }

}
