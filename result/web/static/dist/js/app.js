(function ($) {
    // back to top
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.backTo__top').fadeIn();
        } else {
            $('.backTo__top').fadeOut();
        }
    });
    // scroll body to 0px on click
    $('.backTo__top').click(function () {
        $('body,html').animate({
            scrollTop: 0
        }, 800);
        return false;
    });
    $('.datePicker').datepicker({
        todayHighlight: true
    });
     

}(jQuery));