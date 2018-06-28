$(function () {
    // tooltip
    $('[data-toggle="tooltip"]').tooltip();
    // Date picker
    $('.datePicker').datepicker({
        todayHighlight: true
    });
    // multi select
    $('.multiSelect').searchableOptionList({
        showSelectionBelowList: true,
        showSelectAll: true,
        texts: {
            selectNone: 'Deselect all' 
        }
    });
    
    // Choosen select
    $(".chznSearchSingle").chosen({width: '100%'});
    
    // Input disabled 
    $('.form-group.disabled').children('input').attr('readonly', 'true');
    
    // News Ticker
    $(".newsSlide").bootstrapNews({
            newsPerPage: 2,
            autoplay: true,
            pauseOnHover: true,
            navigation: false,
            direction: 'up',
            newsTickerInterval: 5000,
            onToDo: function () {
            //console.log(this);
        }
    }); 
});

/***********************************/
/* Sidebar Slide in on top */
/**********************************/
$('.student-dashboard__content__header ul').clone().appendTo('.standalone-menu');
$('.student-dashboard__content__header .menu-icon').on('click', function (event) {
    event.preventDefault();
    $('body').addClass('noscroll');
    $('.responsive-standalone-main').addClass('navigation-active');
    $(".responsive-standalone-overlay").animate({
        "opacity": "toggle"
    }, {
        duration: 500
    }, function () {
        $(".responsive-standalone-overlay").fadeIn();
    });
    return false;
});
$('.responsive-standalone-close').on('click', function (event) {
    event.preventDefault();
    $('body').removeClass('noscroll');
    $('.responsive-standalone').removeClass('navigation-active');
    $(".responsive-standalone-overlay").hide();
    return false;
});
$(".responsive-standalone-overlay").on('click', function () {
    $('.responsive-standalone').removeClass('navigation-active');
    $(".responsive-standalone-overlay").hide();
    $('body').removeClass('noscroll');
});
