
/* Sidebar Slide in on top */
/**********************************/
$('.page__sidebar').children().clone().appendTo('.responsive-standalone');
$('.open-menu').on('click', function (event) {
    event.preventDefault();
    $('body').addClass('noscroll');
    $('.responsive-standalone').addClass('navigation-active');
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

$('.js-searchBreadcrumb').on('click', function () {
        setTimeout(function(){
            $(".table__structure-scrollable .scrolling, .scrollingEvent, .category__list ul, .table-responsive.withScroll,.page__sidebar-standaloneNav").niceScroll().remove();
            $(".table__structure-scrollable .scrolling, .scrollingEvent, .category__list ul, .table-responsive.withScroll,.page__sidebar-standaloneNav").niceScroll({
                cursorwidth: '6px',
                zindex: 999,
                cursorcolor: "#999",
                cursoropacitymin:0.4,
                preventmultitouchscrolling: true,
                autohidemode:'leave'
            });
        },10);
        $('.adm-c-tableGrid__wrapper__head').find('.filters-wrapper').toggleClass('hide');
    });


/***********************************/
/* Dropdown switchery clickable function */
/**********************************/
$(".simple__menu li.switchery__click").on("click", function (e) {
    e.stopPropagation();
});

$('.section__sub-link').on('click', function() {
   $(this).toggleClass('active').parents('.section').next('.navigation-toggled').slideToggle();
});
/***********************************/
/* Slide drawer function */
/**********************************/        
$('.button-setting-panel').on('click', function (event) {
    event.preventDefault();
    $('body').addClass('noscroll');
    $('.SettingPanel').addClass('setting-active');
    $(".setting-overlay").animate({
        "opacity": "toggle"
    }, {
        duration: 500
    }, function () {
        $(".setting-overlay").fadeIn();
    });
    return false;
});
$('.SettingPanel__close').on('click', function (event) {
    event.preventDefault();
    $('body').removeClass('noscroll');
    $('.SettingPanel').removeClass('setting-active');
    $(".setting-overlay").hide();
    return false;
});
$(".setting-overlay").on('click', function () {
    $('.SettingPanel').removeClass('setting-active');
    $(".setting-overlay").hide();
    $('body').removeClass('noscroll');
});

/***********************************/
/* All dynamic class on body function */
/**********************************/   

//$('body').addClass(bodyClass);


/***********************************/
/* Dual login fade function */
/**********************************/   

$(".login__dualSection-content-first").on('click', function () {
    $(this).removeClass('blur-section');
    $(".login__dualSection-content-second").addClass('blur-section');
});
$(".login__dualSection-content-second").on('click', function () {
    $(this).removeClass('blur-section');
    $(".login__dualSection-content-first").addClass('blur-section');
});
  
$(".search__toggle #SearchToggle").on('click', function() {
   $(this).next(".searchblock").slideToggle(); 
});
/***********************************/

/***********************************/
/* select dropdown js */
/**********************************/

$(".chzn-select").chosen({width: '100%'});
$(".chzn-multi").chosen({width: '100%'});
$('.sumo-select').SumoSelect({
    okCancelInMulti: true,
    search: true,
    selectAll : true,
});
/***********************************/
/* Switchery Toggle */
/**********************************/
var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));

elems.forEach(function (html) {
    var switchery = new Switchery(html, {color: '#61ed92', secondaryColor: '#c0c4cb', jackColor: '#ffffff'});
});



/***********************************/
/* Enabling Edit */
/**********************************/
$('.overlay-edit').on('click', function () {
    $.each($('.editable_wrapper').find('.controls'), function (index, obj) {
        $(obj).removeClass('selected');
    });
    $(this).closest('.controls').addClass('selected');
});
/***********************************/
/* Noty js */
/**********************************/
function generate(layout) {

    var n = noty({
        text: layout,
        type: 'success',
        dismissQueue: true,
        layout: layout,
        timeout: 2000,
        theme: 'defaultTheme',
        animation: {
            open: 'animated bounceInRight',
            close: 'animated bounceOutRight',
            easing: 'swing',
            speed: 500
        }
    });
}
var tableScroll;
var sidebarScroll;
if ($(window).width() > 992) {
    tableScroll = $(".table__structure-scrollable .scrolling, .scrollingEvent, .category__list ul, .table-responsive.withScroll").niceScroll({
        cursorwidth: '6px',
        zindex: 999,
        cursorcolor: "#999",
        cursoropacitymin:0.4,
        preventmultitouchscrolling: true,
        autohidemode:'leave'
    });
    sidebarScroll = $(".page__sidebar-standaloneNav").niceScroll({
        cursorwidth: '10px',
        zindex: 999,
        cursorcolor: "#3c9cc9",
        cursoropacitymin: 0.4,
        cursorborder: 'none',
        autohidemode: 'leave',
        cursorborderradius: '0px'
    });
};
/***********************************/
/* Tabbing responsive function */
/**********************************/   
$(".tabbable__custom h3").on('click', function () {
    $(this).next('ul').toggleClass('open').slideToggle();
});
var toggleClassFinder = $(".tabbable__custom").find('ul');

$('body').on('click', function (e) {
    if (!$(e.target).hasClass('menuSlide')) {
        if (toggleClassFinder.hasClass('open')) {
            $(".tabbable__custom ul").removeClass('open').slideUp();
        }
    }
});

/* Sidebar Navigation */
var subMenu = $('.page__sidebar-standaloneNav-listing li.sub-children');
if(subMenu) {
    subMenu.append("<span class='arrow'><i class='fa fa-angle-down'></i></span>");
};

var accordianMenu = $('.page__sidebar-standaloneNav-listing > li.sub-children > a');
$(accordianMenu).next('.sub-nav').slideUp();
$(accordianMenu).on('click', function (e) {    
    e.preventDefault();
    e.stopPropagation();
    if ($(this).parent().hasClass('active')) {
        $(this).next('.sub-nav').slideUp();
        $(this).parent('.sub-children').removeClass('active');
    }
    else {
        accordianMenu.next('.sub-nav').slideUp();
        accordianMenu.parent('.sub-children').removeClass('active');
        $(this).next('.sub-nav').slideToggle();
        $(this).parent('.sub-children').addClass('active');
    };
    setTimeout(function(){
       sidebarScroll.resize();
    }, 600);
});

//var accordianSubMenu = $('.page__sidebar-standaloneNav-listing .sub-nav > li.sub-children .arrow');
//$(accordianSubMenu).removeClass('active').prev('.sub-sub-nav').slideUp();
//$(accordianSubMenu).on('click', function (e) {
//    e.preventDefault();
//    e.stopPropagation();
//    if ($(this).hasClass('active')) {
//        $(this).removeClass('active').prev('.sub-sub-nav').slideUp();
//    }
//    else {
//        accordianSubMenu.removeClass('active').prev('.sub-sub-nav').slideUp();
//        $(this).addClass('active').prev('.sub-sub-nav').slideToggle();
//    };
//});



$('.skew-menu').on('click', function() {
   $('body').toggleClass('nav-small'); 
   $(".responsive-standalone-overlay").hide();
});


$(document).ready(function () {
    $('.is__calendar-view__list--days-count ul li.active').click(function () {
        $('.is__calendar-view__list--days-count ul li.active').removeClass('date--selected'); 
        $(this).addClass('date--selected');
   }); 
   
   $("form").on("change", ".file-upload-field", function(){ 
    $(this).parent(".file-upload-wrapper").attr("data-text",         $(this).val().replace(/.*(\/|\\)/, '') );
});
});  
