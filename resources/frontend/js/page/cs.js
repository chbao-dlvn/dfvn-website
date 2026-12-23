import jQuery from "jquery";
window.$ = jQuery;

class cs {
    constructor() {
        this._init();
    }

    _init() {
        $(document).ready(function () {

        });
    }
}

$(() => {
    new cs();
});
