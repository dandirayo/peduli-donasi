$(document).ready(function() {
    resizeLeftMenu();
    $('.addImage').click(function() {
        $(this).parent('.imageContainer').children('.inputImage').click();
    });

    $('.editImage').click(function(){
        $(this).closest('.imageContainer').children('.inputImage').prop('disabled', false);
        $(this).parent('.imageContainer').children('.inputImage').click();
    });

    $('.removeImage').click(function(e) {
        e.preventDefault();
        $(this).closest('.imageContainer').children('.inputImage').prop('disabled', true);
        $(this).closest('.imageContainer').children('.addImage').children('.overlay').children('.newImage').attr('src', null);
        $(this).closest('.imageContainer').children('.inputImage').val(null);

        $(this).closest('.imageContainer').children('.inputImage').prop('disabled', false);
    });

    $('.inputImage').each(function(i, obj) {
        imageOnHover(this);
    });
});

function resizeLeftMenu(){
    var originalBottom = 30;
    var footerHeight= $('.site-footer').height();
    $(window).scroll(function () {
        var distanceToBottom = $(document).height() - $(window).height() - $(window).scrollTop();
        if (distanceToBottom <= footerHeight)
            $(".donationMenu").css('bottom', (footerHeight - distanceToBottom)*2.3 + 'px');
        else
            $(".donationMenu").css('bottom', originalBottom + 'px');
    });


}

function changeImage(t){
    if (t.files && t.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            $(t).parent('.imageContainer').children('.addImage').children('.overlay').children('.newImage').attr('src', e.target.result);
        };

        reader.readAsDataURL(t.files[0]);

        $(t).closest('.imageContainer').children('.inputImage').prop('disabled', true);
        imageOnHover(t);
    }
}

function imageOnHover(t){
    $(t).parent('.imageContainer').children('.addImage').mouseenter(function() {
        $(t).parent('.imageContainer').children('.addImage').children('.imageHover').css('display','flex');
    });

    $(t).parent('.imageContainer').children('.addImage').mouseleave(function() {
        $(t).parent('.imageContainer').children('.addImage').children('.imageHover').hide();
    });
}







