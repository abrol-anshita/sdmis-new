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

    $(".onload__wrapper--content .close, .continue2home").click(function () {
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
    
    // custom tabbing function
    $(".stream__content .sub-content--area").hide();
    $(".stream__content .sub-content--area.first").show();
    $(".stream__content .sub-tabs li a").on('click', function (e) {
        var tabsID = $(this).attr('id');
        if (!$(this).hasClass('selected')) {
            $(this).closest('.sub-tabs').find('li a').removeClass('selected');
            $(this).addClass('selected');
            //var itemId = tabsID.substring(1, tabsID.length);
            $('#'+tabsID + 'C').closest('.sub-content').find(".sub-content--area").hide();
            $('#' + tabsID + 'C').fadeIn('slow');
        }
    });

    //Show Error Message
    $.fn.General_ShowErrorMessage = function (options) {
        var defaults = {
            message: '',
            type: 'error',
            timeout: 2000,
            title: 'Error',
            eventCallback: function () {}
        };

        var opts = $.extend({}, defaults, options);

        bootbox.alert({
            title: opts.title,
            message: opts.message || 'error',
            className: "modal__wrapper",
            buttons: {
                ok: {
                    label: 'Ok',
                    className: 'button blue small'
                }
            },
            callback: function () {
                if (opts.eventCallback && typeof opts.eventCallback === 'function') {
                    opts.eventCallback();
                }
            }
        });
    };

    $.fn.hideScreenLoader = function (options) {
        var defaults = {};
        var opts = $.extend({}, defaults, options);
        $('#globalLoader').hide();
    };
    
    $.fn.showScreenLoader = function (options) {
        var defaults = {};
        var opts = $.extend({}, defaults, options);
        $('#globalLoader').show();
    };

});

$(document).ready(function () {
    $('.streams__wrapper-banner').slick({
        dots: true,
        infinite: true,
        arrows: true,
        speed: 1000,
        arrows: false,
        autoplay: true,
        autoplaySpeed: 2000,
        slidesToShow: 1
    });

    $('.ooscbanner').slick({
        dots: true,
        infinite: true,
        arrows: false,
        speed: 1000,
        autoplay: true,
        autoplaySpeed: 2000,
        slidesToShow: 1
    });

});


/***********************************/
/* Sidebar Slide in on top */
/**********************************/
$('.menu-section').clone().appendTo('.standalone-menu');
$('.navigation__wrapper-menu-icon').on('click', function (event) {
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

var subMenu = $('.responsive-standalone li.dropdown');
if(subMenu) {
    subMenu.append("<span class='arrowIcon'><i class='fa fa-angle-down'></i></span>");
};

var accordianMenu = $('.responsive-standalone .menu-section > li.dropdown > span');
$(accordianMenu).removeClass('active').prev('.sub-menu').slideUp();
$(accordianMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-menu').slideUp();
    }
    else {
        accordianMenu.removeClass('active').prev('.sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-menu').slideToggle();
    };
});

// for Seound Level
var accordianSubMenu = $('.responsive-standalone .menu-section .sub-menu > li.dropdown > span');
$(accordianSubMenu).removeClass('active').prev('.sub-sub-menu').slideUp();
$(accordianSubMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-sub-menu').slideUp();
    }
    else {
        accordianSubMenu.removeClass('active').prev('.sub-sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-sub-menu').slideToggle();
    };
});

// for third Level
var accordianSubMenu = $('.responsive-standalone .menu-section .sub-sub-menu > li.dropdown > span');
$(accordianSubMenu).removeClass('active').prev('.sub-sub-sub-menu').slideUp();
$(accordianSubMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-sub-sub-menu').slideUp();
    }
    else {
        accordianSubMenu.removeClass('active').prev('.sub-sub-sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-sub-sub-menu').slideToggle();
    };
});

// for Fourth Level
var accordianSubMenu = $('.responsive-standalone .menu-section .sub-sub-sub-menu > li.dropdown > span');
$(accordianSubMenu).removeClass('active').prev('.sub-sub-sub-sub-menu').slideUp();
$(accordianSubMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-sub-sub-sub-menu').slideUp();
    }
    else {
        accordianSubMenu.removeClass('active').prev('.sub-sub-sub-sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-sub-sub-sub-menu').slideToggle();
    };
});

// for Fifth Level
var accordianSubMenu = $('.responsive-standalone .menu-section .sub-sub-sub-sub-menu > li.dropdown > span');
$(accordianSubMenu).removeClass('active').prev('.sub-sub-sub-sub-sub-menu').slideUp();
$(accordianSubMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-sub-sub-sub-sub-menu').slideUp();
    }
    else {
        accordianSubMenu.removeClass('active').prev('.sub-sub-sub-sub-sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-sub-sub-sub-sub-menu').slideToggle();
    };
});


// for sixth Level
var accordianSubMenu = $('.responsive-standalone .menu-section .sub-sub-sub-sub-sub-menu > li.dropdown > span');
$(accordianSubMenu).removeClass('active').prev('.sub-sub-sub-sub-sub-sub-menu').slideUp();
$(accordianSubMenu).on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        $(this).removeClass('active').prev('.sub-sub-sub-sub-sub-sub-menu').slideUp();
    }
    else {
        accordianSubMenu.removeClass('active').prev('.sub-sub-sub-sub-sub-sub-menu').slideUp();
        $(this).addClass('active').prev('.sub-sub-sub-sub-sub-sub-menu').slideToggle();
    };
});

(function ($) {
    $.fn.getTextValue = function(){
        var value = new DOMParser().parseFromString(this.val(), 'text/html');
        value = (value.body.textContent || "").trim();
        value = value.replace(/[ ]{2,}/g, ' '); // remove multiple spaces
        this.val(value); // replacing the new value in element
        return value;
    }
    $.fn.yiiValidateForm = function (options) {
        var defaults = {
            onlyAttributes: [], // overrides excluded Attributes
            excludedAttributes: [],
            onSuccess: function () {},
            onError: function () {}
        };
        var $form = $(this);
        var result = false;

        var opts = $.extend({}, defaults, options);
        var onlyAttributes = opts.onlyAttributes;
        var excludedAttributes = opts.excludedAttributes;

        var data = $form.data("yiiActiveForm");
        var forExclusion = false;

        if((!onlyAttributes.length) && excludedAttributes.length) {
            forExclusion = true;
        }
        $.each(data.attributes, function(index,attribute) {
            if( (!forExclusion && onlyAttributes.includes(attribute.name)) 
            || (forExclusion && !excludedAttributes.includes(attribute.name))
            || !(onlyAttributes.length || excludedAttributes.length)
            ){
                this.status = 3;
            }
        });
        $form.yiiActiveForm("validate");

        if($form.find('.has-error').length > 0){
            if (opts.onError && typeof opts.onError === 'function') {
                opts.onError($form);
            }
        } else if (opts.onSuccess && typeof opts.onSuccess === 'function') {
            result = true;
            opts.onSuccess($form);
        }
        this.result = result;
        return this;
    };
}(jQuery));