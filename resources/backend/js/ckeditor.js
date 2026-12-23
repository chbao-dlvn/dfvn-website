import jQuery from 'jquery';
window.$ = jQuery;

var options = {
    height: 500,
    filebrowserImageBrowseUrl: '/petit/media-filemanager?type=Files',
    filebrowserImageUploadUrl: '/petit/media-filemanager/upload?type=Files&_token=',
    filebrowserBrowseUrl: '/petit/media-filemanager?type=Files',
    filebrowserUploadUrl: '/petit/media-filemanager/upload?type=Files&_token='
};
$('.editor').each(function(e){
    CKEDITOR.replace( this.id, options);
}, options);




