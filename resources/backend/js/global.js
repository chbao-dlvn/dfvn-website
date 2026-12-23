var singleModal = document.getElementById('singleModal')
if(singleModal){
    singleModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        var button = event.relatedTarget
        // Extract info from data-bs-* attributes
        var recipient = button.getAttribute('data-bs-whatever')
        // If necessary, you could initiate an AJAX request here
        // and then do the updating in a callback.
        //
        var src =  button.getAttribute('data-src');

        // Update the modal's content.
        var modalTitle = singleModal.querySelector('.modal-title')
        var modalBody = singleModal.querySelector('.modal-body')

        modalTitle.textContent = src
        modalBody.innerHTML = "<img src='"+src+"' style=\"width:100%\" >"
    })

}

var checkAll = document.getElementById('checkAll')
if(checkAll){
    $("#checkAll").click(function(){
        $('.js-checkbox').not(this).prop('checked', this.checked);
    });
}

$(".show-password, .hide-password").on('click', function() {
    var passwordId = $(this).attr('data-id');
    if ($(this).hasClass('show-password')) {
        $("#" + passwordId).attr("type", "text");
        $(this).parent().find(".show-password").hide();
        $(this).parent().find(".hide-password").show();
    } else {
        $("#" + passwordId).attr("type", "password");
        $(this).parent().find(".hide-password").hide();
        $(this).parent().find(".show-password").show();
    }
});
