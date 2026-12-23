import jQuery from "jquery";
window.$ = jQuery;


if($('.layout-js').length > 0){

    if($('.layout-js').val() > 0){
        let url = "/"+$(".route-js").val()+ "/layout/get";
        let csrf =$("meta[name=csrf-token]");
        let idRoute =$(".idRoute").val();
        let routePage =$(".routePage").val();
        $.post(url,
            {
                id: $('.layout-js').val(),
                idRoute: idRoute,
                routePage: routePage,
                "_token": csrf.attr("content"),
            },
            function(data, status){
                if(data.vi != ''){
                    $('.data_layout_form_title').removeClass('d-none');
                    $(".data_layout_form_vi").html(data.vi);
                    $(".data_layout_form_en").html(data.en);
                }
            });
    }
    $('.layout-js').on('change', function() {
        if(this.value.length > 0){
            let url = "/"+$(".route-js").val()+ "/layout/get";
            let csrf =$("meta[name=csrf-token]");
            let idRoute =$(".idRoute").val();
            let routePage =$(".routePage").val();
            $.post(url,
                {
                    id: this.value,
                    idRoute: idRoute,
                    routePage: routePage,
                    "_token": csrf.attr("content"),
                },
                function(data, status){
                    if(data.vi != ''){
                        $('.data_layout_form_title').removeClass('d-none');
                        $(".data_layout_form_vi").html(data.vi);
                        $(".data_layout_form_en").html(data.en);
                    }
                });
        }
    });

}
