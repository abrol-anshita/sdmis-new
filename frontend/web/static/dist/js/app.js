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

    $(".onload__wrapper--content .close").click(function () {
        $(".onload__wrapper").hide();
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


    $('.streamTileOne').clone().appendTo('.streamTileOne--full');
    $('.streamTileTwo').clone().appendTo('.streamTileTwo--full');
    $('.streamTileThree').clone().appendTo('.streamTileThree--full');


    $('.stream-wrapper__main a.strm1--detail').on('click', function (event) {
        $(".stream-wrapper__main--tile").hide();
        $(".stream-wrapper__main--fullcontent").show();
        $(".streamTileTwo--full").hide();
        $(".streamTileThree--full").hide();
        $(".streamTileOne--full").show();
        return false;
    });
    $(".stream-wrapper__main--fullcontent").on('click', '.strm--back', function (event) {
        $(".stream-wrapper__main--tile").show();
        $(".streamTileOne--full").hide();
    });


    $('.stream-wrapper__main a.strm2--detail').on('click', function (event) {
        $(".stream-wrapper__main--tile").hide();
        $(".stream-wrapper__main--fullcontent").show();
        $(".streamTileOne--full").hide();
        $(".streamTileThree--full").hide();
        $(".streamTileTwo--full").show();
        return false;
    });
    $(".stream-wrapper__main--fullcontent").on('click', '.strm--back', function (event) {
        $(".stream-wrapper__main--tile").show();
        $(".streamTileTwo--full").hide();
    });

    $('.stream-wrapper__main a.strm3--detail').on('click', function (event) {
        $(".stream-wrapper__main--tile").hide();
        $(".stream-wrapper__main--fullcontent").show();
        $(".streamTileOne--full").hide();
        $(".streamTileTwo--full").hide();
        $(".streamTileThree--full").show();
        return false;
    });
    $(".stream-wrapper__main--fullcontent").on('click', '.strm--back', function (event) {
        $(".stream-wrapper__main--tile").show();
        $(".streamTileThree--full").hide();
    });
});

$(document).ready(function () {
    //$(".stream__content .sub-tabs li a:not(:first)").addClass('notSelected');
    $(".stream__content .sub-content--area").hide();
    $(".stream__content .sub-content--area:first").show();
});
$(function () {
    $(".stream__content .sub-tabs li a").on('click', function () {
        var tabsID = $(this).attr('href');
        if(!$(this).hasClass('selected')) {
            console.log('aa');
            $('.stream__content .sub-tabs li a').removeClass('selected');
            //$(this).removeClass('notSelected');
            $(this).addClass('selected');
            $(".stream__content .sub-content--area").hide();
            var itemId = tabsID.substring(1, tabsID.length);
            console.log(itemId); 
            $('#' + itemId).fadeIn('slow');
        }
    });
});
