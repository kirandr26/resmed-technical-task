jQuery(document).ready(function ($) {

    function showSlide(index) {
        $('.slide').removeClass('active').fadeOut(200);
        $('.slide').eq(index).addClass('active').fadeIn(300);

        $('.dot').removeClass('active');
        $('.dot').eq(index).addClass('active');
    }

    // Dot Click Event
    $('.dot').on('click', function () {
        var slideIndex = $(this).data('slide');
        showSlide(slideIndex);
    });

});
