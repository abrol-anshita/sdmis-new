(function () {
    $('.testSelAll2').SumoSelect({
        selectAll: true,
        csvDispCount : 10
    });


    $(".chzn-select").chosen();

    $('[data-toggle="tooltip"]').tooltip();

    
	
	$('.js-datetimepicker').datetimepicker({
    format:'DD-MM-YYYY'
	});
	
	$('.js-datetimepicker-withtime').datetimepicker();


    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch-green'));
    elems.forEach(function (html) {
        var switchery = new Switchery(html, {
            color: '#ffffff',
            secondaryColor: '#dedede',
            jackColor: '#2ec4b6'
        });
    });

    // for open sidebar filter
    $('.js-open-sidebarFilter').on('click', function () { 
        $('.adm-c-filter__wrapper').addClass('active'); 
    });
    $('.js-close-sidebarFilter').on('click', function () {
        $('.adm-c-filter__wrapper').removeClass('active'); 
    });


    $('.js-drawerOpen').on('click', function () {
        $('.js-drawerMain').addClass('active');
    });
    
    $('.js-drawerOpenResponsive').on('click', function () {
        $('.adm-c-sideBar').addClass('active');
    });

    $('.js-drawerOpenResponsive').on('click', function () {  
        $('.adm-c-sideBar').addClass('active');
    });

    $('.adm-c-sideBar .close-icon .icon--expanded').on('click', function () {
        $('.adm-c-sideBar').removeClass('active');
    });

    $('.adm-c-sideBar .close-icon .icon--expanded').on('click', function () {
        $(this).closest('.adm-c-sideBar__container').addClass('icons-only');
        $('body').addClass('sub-sidebar sub-sidebar-md');
        $('.c-pageContainer__wrapper').addClass('sidebar-collapsed');
    });
    
    $('.adm-c-sideBar .close-icon .icon--colapsed').on('click', function () {
        $(this).closest('.adm-c-sideBar__container').removeClass('icons-only');
        $('body').removeClass('sub-sidebar sub-sidebar-md');
        $('.c-pageContainer__wrapper').removeClass('sidebar-collapsed');
    });

    $('.adm-c-header__wrapper__hamburgerIcon').on('click', function() {
        $('.adm-c-sideBar').addClass('sidebarOpen');
    });

    $('.adm-c-sideBar__overlay, .icon--responsive').on('click', function() {
        $(this).closest('.adm-c-sideBar').removeClass('sidebarOpen');
    });

    $('.adm-c-header__wrapper__hamburgerIcon').on('click', function () {
        $('.adm-c-sideBar').addClass('adm-u-responsiveBar');
    });

    $('.adm-c-sideBar__overlay, .icon--responsive').on('click', function () {
        $('.adm-c-sideBar').removeClass('adm-u-responsiveBar');
    });

    function sideBarFunction() {
        var sideBarMenu = $('.adm-c-sideBar__navigation__item.js-sidebarItem');
        $(sideBarMenu).on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if ($(window).width() > 992) {
                if ($('body').hasClass('sub-sidebar sub-sidebar-md')) {
                    return;
                }
            }
            if ($(this).parent('.js-sidebarList').hasClass('selected')) {
                $(this).next('.sub-dropdown').slideUp();
                $(this).parent('.js-sidebarList').removeClass('selected');
            } else {
                sideBarMenu.next('.sub-dropdown').slideUp();
                sideBarMenu.parent('.js-sidebarList').removeClass('selected');
                $(this).next('.sub-dropdown').slideToggle();
                $(this).parent('.js-sidebarList').addClass('selected');
            };
        });

        // setTimeout(function(){
            var selected = $('.js-sidebarList .sub-dropdown__list.active');
            if(selected.length){
                selected.closest('.js-sidebarList').addClass('selected');
                selected.closest('.sub-dropdown').show();
    
            }
        // },300);
    };

    sideBarFunction();

    $('.js-formAccordian').on('click', function() {
        $(this).closest('.adm-c-tableGrid__wrapper__head').find('.filters-wrapper').toggleClass('hide');
    })

})(jQuery);