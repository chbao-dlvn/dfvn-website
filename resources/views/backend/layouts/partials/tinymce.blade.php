<script src={{ url('vendor/tinymce/tinymce.min.js') }}></script>
<script>
    // tinymce.init({
    //     selector: '.editor',
    //     height: 500,
    //     plugins: [
    //         'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
    //         'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
    //         'insertdatetime', 'media', 'table', 'help', 'wordcount'
    //     ],
    //     toolbar: 'undo redo | blocks | ' +
    //         'bold italic backcolor | alignleft aligncenter ' +
    //         'alignright alignjustify | bullist numlist outdent indent | ' +
    //         'removeformat | help',
    //     content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
    //     promotion: false,
    //
    // });

    function escapeHTML(str) {
        var
            js = /javascript:/g;
            js1 = /text\/x-scriptlet/g;
            js2 = /javascript:/g;
            js3 = /text\/javascript/g;
            js4 = /<\/script>/g;

        str = str.replace(js, "").replace(js1, "").replace(js2, "").replace(js3, "").replace(js4, "");
        var pattern = /on(\w+?)="(.*?)"/g;
        str = str.replace(pattern, "");
        var pattern = /on(\w+?)=(\w+.*?)/g;
        str = str.replace(pattern, "");
        return str;
    }
    var editor_config = {
        promotion: false,
        path_absolute : "/",
        keep_styles: true,
        verify_html: false,
        valid_children : '+body[style]',
        selector: '.editor',
        relative_urls: false,
        plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
        toolbar: 'code visualblocks undo redo | blocks fontfamily fontsizeinput | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview | insertfile image media link anchor',
        extended_valid_elements : "style,link[href|rel]|img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name|loading=lazy]",
        importcss_append: true,
        image_advtab: true,
        image_title: true,
        custom_elements:"style,link,~link",
        link_default_target: '_blank',
        quickbars_insert_toolbar: 'h2 h3 h4 h5 quicktable image codesample',
        quickbars_selection_toolbar: 'h2 h3 h4 h5 bold italic underline | formatselect | bullist numlist | blockquote quicklink',
        init_instance_callback: function(editor) {
            editor.on('BeforeSetContent', function (e) {
                e.content = escapeHTML(e.content);
            });
            editor.on('PastePreProcess', function (e) {
                e.content = escapeHTML(e.content);
            });
        },
        file_picker_callback : function(callback, value, meta) {
            var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
            var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

            var cmsURL = editor_config.path_absolute + '{{ config('app.route-backend') }}' + '/media-filemanager?editor=' + meta.fieldname;

            if (meta.filetype == 'image') {
                //cmsURL = cmsURL + "&type=image";
                cmsURL = cmsURL + "&type=fileupload";
            } else {
                //cmsURL = cmsURL + "&type=Files";
                cmsURL = cmsURL + "&type=fileupload";
            }

            tinyMCE.activeEditor.windowManager.openUrl({
                url : cmsURL,
                title : 'Filemanager',
                width : x * 0.8,
                height : y * 0.8,
                resizable : "yes",
                close_previous : "no",
                onMessage: (api, message) => {
                    url = message.content.replace(/^.*\/\/[^\/]+/, '')
                    callback(url);
                }
            });
        }
    };

    var editor_configCareer = {
        promotion: false,
        path_absolute : "/",
        keep_styles: true,
        verify_html: false,
        valid_children : '+body[style]',
        selector: '.editor-career',
        relative_urls: false,
        plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
        toolbar: 'code visualblocks undo redo | blocks fontfamily fontsizeinput | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview | insertfile image media link anchor',
        extended_valid_elements : "style,link[href|rel]|img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name|loading=lazy]",
        importcss_append: true,
        image_advtab: true,
        image_title: true,
        custom_elements:"style,link,~link",
        link_default_target: '_blank',
        quickbars_insert_toolbar: 'h2 h3 h4 h5 quicktable image codesample',
        quickbars_selection_toolbar: 'h2 h3 h4 h5 bold italic underline | formatselect | bullist numlist | blockquote quicklink',
        init_instance_callback: function(editor) {
            editor.on('BeforeSetContent', function (e) {
                e.content = escapeHTML(e.content);
            });
            editor.on('PastePreProcess', function (e) {
                e.content = escapeHTML(e.content);
            });
        },
        file_picker_callback : function(callback, value, meta) {
            var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
            var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

            var cmsURL = editor_config.path_absolute + '{{ config('app.route-backend') }}' + '/media-filemanager?editor=' + meta.fieldname;

            if (meta.filetype == 'image') {
                cmsURL = cmsURL + "&type=career";
            } else {
                cmsURL = cmsURL + "&type=Files";
            }

            tinyMCE.activeEditor.windowManager.openUrl({
                url : cmsURL,
                title : 'Filemanager',
                width : x * 0.8,
                height : y * 0.8,
                resizable : "yes",
                close_previous : "no",
                onMessage: (api, message) => {
                    url = message.content.replace(/^.*\/\/[^\/]+/, '')
                    callback(url);
                }
            });
        }
    };

    tinymce.init(editor_configCareer);
    tinymce.init(editor_config);
</script>
