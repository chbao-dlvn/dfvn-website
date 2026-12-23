import jQuery from 'jquery';
window.$ = jQuery;


$( ".type-js" ).change(function() {
    let clss = 'setting-' + $( this ).val();
    $( ".setting" ).addClass('d-none');
    $( "." + clss).removeClass('d-none');
});
