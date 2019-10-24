function navigationToggle(){
  if ($(window).width() > 991) {
    $('.menu--toggler').on('click', function () { 
        $('body').toggleClass('nav--samll');  
    })
  }
  else {
    $('body').removeClass('nav--samll');  
  };
}   
//Chosen Functions
 $('.chosen-select').chosen();
 $('.chosen-select.js-withoutsearch').chosen({
      "disable_search": true
   }); 
   
   
$( document ).ready(function() { 

// Top Menu Functions Begin

  //Menu Fix on top
    // $(window).scroll(function(){
    //   var sticky = $('.fix--ontop'),
    //       scroll = $(window).scrollTop();
    
    //   if (scroll >= 70) sticky.addClass('c-navigation--fixed');
    //   else sticky.removeClass('c-navigation--fixed');
    // });
   


// Top Menu Functions End


// Other Functions Begin

  //Filter Function
    $('.js-filter').click(function(){
      $('.filters-wrapper').slideToggle(); 
    });

  //Advance Filter Function
    $('.js-openadvancefilter a').click(function(){
      var txt = $(".filters-wrapper ul>li.hide").is(':visible') ? ' More Advance Filter' : 'Less Advance Filter';  
      $(".js-openadvancefilter a").text(txt);
      $('.filters-wrapper ul>li.hide').slideToggle(); 
    });  



//  //Ellipsis Functions
//    $('.c-header__main-toolbar-wrapper .user--name').ellipsis({
//      lines: 1,              
//      ellipClass: 'ellip',   
//      responsive: true       
//    });

  //Scrolling Functions
//    $(".js-table-scrolling").niceScroll(".table");
//
//    $(".js-menu-scroll").niceScroll(".menu--section");



  // Call custom Functions
    navigationToggle();
    $(window).resize(function() {
      navigationToggle();
    });    
// Other Functions End 



// Conditions Functions Begin

  // no scroll on nav small  - Sidebar Menu
  if ($("body").hasClass("nav--small")) {
    $(".menu--section").addClass('js-menu-scroll'); 
  } 
   
  $.sidebarMenu($('.sidebar-menu'));
  $.sidebarMenu($('.top--menu'));

  // Add sidebar-menu on ul  - Sidebar Menu
  if ($("body").hasClass("sidebar--menu")) {
      $(".menu--section").addClass('sidebar-menu');
      $.sidebarMenu($('.sidebar-menu'))
    }
    else{
      $(".menu--section").removeClass('sidebar-menu');
  }

  // Add Scroll on Sidebar Menu  - Sidebar Menu
  if ($("body").hasClass("sidebar--menu")) {
    $(".menu--section").addClass('js-menu-scroll'); 
  }
  else{
    $(".menu--section").removeClass('js-menu-scroll');
  }  
 
  // Display toggler icon When sidbar menu shows  - Sidebar Menu
  if ($("body").hasClass("sidebar--menu")) {
      $(".c-header__main-toggler").addClass('c-header__main-toggler--icon');
    }
    else{
      $(".c-header__main-toggler").removeClass('c-header__main-toggler--icon');
  }

  // Add top-menu on ul  - Top Menu
  if ($("body").hasClass("top--menu")) {
      $(".menu--section").addClass('top-menu');
    }
    else{
      $(".menu--section").removeClass('top-menu');
  }

  // Add fix--ontop on navigation  - Top Menu
  if ($("body").hasClass("top--menu")) {
      $(".c-navigation").addClass('fix--ontop');
    }
    else{
      $(".c-navigation").removeClass('fix--ontop');
  }

  // Display toggler image When top menu shows  - Top Menu
  if ($("body").hasClass("top--menu")) {
      $(".c-header__main-toggler").addClass('c-header__main-toggler--image');
    }
    else{
      $(".c-header__main-toggler").removeClass('c-header__main-toggler--image');
  }

  // Remove scroller when top menu shows
  if ($("body").hasClass("top--menu")) {
      $(".menu--section").removeClass('js-menu-scroll');
    }
    else{
      $(".menu--section").removeClass('js-menu-scroll');
  }

  // Remove menu-breakup class from sidebar menu  - Sidebar Menu
  if ($("body").hasClass("sidebar--menu")) {
      $(".menu--section").removeClass('menu--breakup');
    }
    else{
      $(".menu--section").addClass('menu--breakup');
  }
 
// Conditions Functions End    
});




// Sidebar Menu Js 
$.sidebarMenu = function(menu) {
    var animationSpeed = 300;
    
    $(menu).on('click', 'li a', function(e) {
      var $this = $(this);
      var checkElement = $this.next();
  
      if (checkElement.is('.treeview-menu') && checkElement.is(':visible')) {
        checkElement.slideUp(animationSpeed, function() {
          checkElement.removeClass('menu-open');
        });
        checkElement.parent("li").removeClass("active");
      }
  
      //If the menu is not visible
      else if ((checkElement.is('.treeview-menu')) && (!checkElement.is(':visible'))) {
        //Get the parent menu
        var parent = $this.parents('ul').first();
        //Close all open menus within the parent
        var ul = parent.find('ul:visible').slideUp(animationSpeed);
        //Remove the menu-open class from the parent
        ul.removeClass('menu-open');
        //Get the parent li
        var parent_li = $this.parent("li");
  
        //Open the target menu and add the menu-open class
        checkElement.slideDown(animationSpeed, function() {
          //Add the class active to the parent li
          checkElement.addClass('menu-open');
          parent.find('li.active').removeClass('active');
          parent_li.addClass('active');
        });
      }
      //if this isn't a link, prevent the page from being redirected
      if (checkElement.is('.treeview-menu')) {
        e.preventDefault();
      }
    });
  } 
 
  //Responsive Stand alone 
  $('.c-navigation').children().clone().appendTo('.responsive__standalone');
  $('.menu--toggler').on('click', function (event) {
    event.preventDefault();
    $('body').addClass('noscroll');
    // $(".menu--section").removeClass('top-menu');
    // $(".menu--section").addClass('sidebar-menu');
    $('.responsive__standalone').addClass('navigation-active');
    $(".responsive__standalone-overlay").animate({
        "opacity": "toggle"
    }, {
        duration: 500
    }, function () {
        $(".responsive__standalone-overlay").fadeIn();
    });
    return false;
  });
  $('.responsive__standalone-close').on('click', function (event) {
    event.preventDefault();
    $('body').removeClass('noscroll');
    $('.responsive__standalone').removeClass('navigation-active');
    $(".responsive__standalone-overlay").hide();
    return false;
  });
  $(".responsive__standalone-overlay").on('click', function () {
    $('.responsive__standalone').removeClass('navigation-active');
    $(".responsive__standalone-overlay").hide();
    $('body').removeClass('noscroll');
  });


// Add Scroller on table  
var tableScroll;
var sidebarScroll;
if ($(window).width() > 992) {
    tableScroll = $(".c-table__structure-scrollable .scrolling, .js-sidebar-scroll").niceScroll({
        cursorwidth: '6px',
        zindex: 999,
        cursorcolor: "#999",
        cursoropacitymin:0.4,
        preventmultitouchscrolling: false,
        autohidemode:'leave'
    }); 
};

//Top menu Bihave like sidebar 
$('.c-header__main-toolbar-item--menu .menu--toggler').on('click', function (event) {
  event.preventDefault();
   $(".menu--section").removeClass('top-menu');
   $(".menu--section").removeClass('menu--breakup');
   $(".menu--section").addClass('sidebar-menu');
});


 
  $(".c-navigation__main").sticky({ topSpacing: 0 });
 