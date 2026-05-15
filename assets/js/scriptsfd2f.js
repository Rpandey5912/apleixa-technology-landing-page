var $ = jQuery.noConflict();

/* Script on ready
------------------------------------------------------------------------------*/

$(document).ready(function(){






     $('.hero_slider').slick({

      dots: false,
      infinite: true,
      arrows: false,
      autoplay: true,
      speed: 800,
      slidesToShow: 1,
      prevArrow:"<button class='slick-prev slick-arrow'><i class='fa fa-chevron-left'></i></button>",
 nextArrow:"<button class='slick-next slick-arrow'><i class='fa fa-chevron-right'></i></button>",
      responsive: [
          {
          breakpoint: 767,
          settings: {
            slidesToShow: 1,
             dots: false,
            arrows: true,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1,
           dots: false,
            arrows: true,
            slidesToScroll: 1
          }
        }
      ]
    });

$('.a-m-slider').slick({

      dots: false,
      infinite: true,
      arrows: false,
      autoplay: true,
      speed: 800,
      slidesToShow: 1,
      prevArrow:"<button class='slick-prev slick-arrow'><i class='fa fa-chevron-left'></i></button>",
 nextArrow:"<button class='slick-next slick-arrow'><i class='fa fa-chevron-right'></i></button>",
      responsive: [
          {
          breakpoint: 767,
          settings: {
            slidesToShow: 1,
             dots: false,
            arrows: true,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1,
           dots: false,
            arrows: true,
            slidesToScroll: 1
          }
        }
      ]
    });





$('.divisions_slider').slick({
  dots: true,
 infinite: true,
 arrows: false,
 autoplay: true,
 speed: 300,
 rows: 1,
 prevArrow:"<button class='slick-prev slick-arrow'><i class='fa fa-chevron-left'></i></button>",
 nextArrow:"<button class='slick-next slick-arrow'><i class='fa fa-chevron-right'></i></button>",
 slidesToScroll: 1,
 slidesToShow: 4,
 responsive: [
   {
     breakpoint: 1023,
     settings: {
       slidesToShow: 3,
     
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 767,
     settings: {
       slidesToShow: 1,
      arrows: true,
       dots: false,
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 480,
     settings: {
       slidesToShow: 1,
    arrows: true,
       dots: false,
       slidesToScroll: 1
     }
   }
 ]
});



$('.floor_slider').slick({
  dots: true,
 infinite: true,
 arrows: false,
 autoplay: true,
 speed: 300,
 rows: 1,
 prevArrow:"<button class='slick-prev slick-arrow'><i class='fa fa-chevron-left'></i></button>",
      nextArrow:"<button class='slick-next slick-arrow'><i class='fa fa-chevron-right'></i></button>",
 slidesToScroll: 4,
 slidesToShow: 4,
 responsive: [
   {
     breakpoint: 1023,
     settings: {
       slidesToShow: 3,
     
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 767,
     settings: {
       slidesToShow: 1,
      dots: false,
      arrows: true,
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 480,
     settings: {
       slidesToShow: 1,
     dots: false,
      arrows: true,
       slidesToScroll: 1
     }
   }
 ]
});




   $('.testi_slider').slick({

    dots: true,
    infinite: true,
    arrows: false,
    autoplay: true,
    speed: 300,
    slidesToScroll: 1,
    slidesToShow: 1,

    
  });




$('.client_slider').slick({
  dots: true,
 infinite: true,
 arrows: false,
 autoplay: true,
 speed: 300,
 rows: 1,
 slidesToScroll: 1,
 slidesToShow: 1,
 responsive: [
   {
     breakpoint: 1023,
     settings: {
       slidesToShow: 1,
       arrows: false,
       dots: false,
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 767,
     settings: {
       slidesToShow: 1,
       arrows: false,
       dots: false,
       slidesToScroll: 1
     }
   },
   {
     breakpoint: 480,
     settings: {
       slidesToShow: 1,
       arrows: false,
       dots: false,
       slidesToScroll: 1
     }
   }
 ]
});






$(function() {
  //$(' .acc__card:nth-child(1) .acc__title').addClass('active');
  //$(' .acc__card:nth-child(1) .acc__panel').css('display','block');
  $('.acc__title').click(function(j) {

    var dropDown = $(this).closest('.acc__card').find('.acc__panel');
    $(this).closest('.acc').find('.acc__panel').not(dropDown).slideUp();

    if ($(this).hasClass('active')) {
      $(this).removeClass('active');
    } else {
      $(this).closest('.acc').find('.acc__title.active').removeClass('active');
      $(this).addClass('active');
    }

    dropDown.stop(false, true).slideToggle();
    j.preventDefault();
  });
});



$(".Quote-btn").click(function() {
    $('html,body').animate({
        scrollTop: $(".quote_scroll").offset().top - 350},
        'slow');
});
	
$(".m-btn").click(function() {
    $('html,body').animate({
        scrollTop: $(".quote_scroll").offset().top - 300},
        'slow');
});	

$(".call-to-action a.make-btn").click(function() {
    $('html,body').animate({
        scrollTop: $(".footer-inquiry").offset().top - 300},
        'slow');
});





   /* Aos Animation */
    //AOS.init();
  //  AOS.init({
    //  duration: 1200,
    //})


});

/* Script on load
------------------------------------------------------------------------------*/
$(window).load(function() {
    // page is fully loaded, including all frames, objects and images
});

/* Script on scroll
------------------------------------------------------------------------------*/
$(window).scroll(function() {
   /* Sticky Header Function */
    headerHeight();




});

/* Script on resize
------------------------------------------------------------------------------*/
$(window).resize(function() {
   /* Sticky Header Function */
    headerHeight();

});


jQuery(document).ready(function ($) {
  $(".mobile-bar, .mobile-bar, .sticky_nav ul li a").click(function () {
    $('.mobile-bar #nav-icon4') .toggleClass('open');
    $(".sticky_header").animate({
      height: "toggle",
      opacity: "toggle"
    }, "slow");
  });

    $( ".slick-track" ).wrap( "<div class='new'></div>" );



		});


/* Script all functions
------------------------------------------------------------------------------*/

/* Sticky Header Function */
function headerHeight() {
    var headerHeight = jQuery('.memu_top').outerHeight();
    if (jQuery(window).scrollTop() > headerHeight) {
        jQuery('#header').addClass("fixed");
        jQuery('.mobile-header').addClass("fixed");

    } else {
        jQuery('#header').removeClass("fixed");
        jQuery('.mobile-header').removeClass("fixed");
    }
}





  $(function () {
    $(".col-3").slice(0, 10).show();
    $("body").on('click touchstart', '.load-more', function (e) {
      e.preventDefault();
      $(".col-3:hidden").slice(0, 10).slideDown();
      if ($(".col-3:hidden").length == 0) {
        $(".load-more").css('visibility', 'hidden');
      }
    
      $('html,body').animate({
        //scrollTop: $(this).offset().top
      }, 1000);
    });

  });



$(function () {
    
  var filterList = {
  
    init: function () {
    
      // https://mixitup.kunkalabs.com/
      $('#gallery').mixItUp({
        selectors: {
          target: '.gallery-item',
          filter: '.filter' 
        },
        load: {
          filter: '.interior, .amenities, .outsideview, .floorplan, .work, .plots' // show all items on page load.
        }     
      });             
    
    }

  };
  
  // Filter ALL the things
  filterList.init();
  
});




//Function to mark an item from a section width a css class.
function menuOnScroll(mySection, myMenu, myClass) {
  $(window).scroll(function(){
    var elScroll = $(window).scrollTop();
    $(mySection).each(function(i){
      if ($(this).offset().top <= elScroll) {
        $(myMenu).removeClass(myClass);
        $(myMenu).eq(i).addClass(myClass);
      }
    });
  });
}
//Call function.
//First parameter will be the section that we want to go.
//Second will be the item that will change his css.
//Third will be the class css to add to the item( Our second parameter) Is IMPORTAT to note that we must to skip the dot of our class.
menuOnScroll('section','nav.sticky_nav ul li a', 'inSection');



//Function to animate the scroll when click on a menu item.
//IMPORTANT. This function is only use for animate the scroll, you could skip it if you want.
function scrollToAnyPoint (navItem) {
  var getAttr;
  $(navItem).click(function(e){
    e.preventDefault();
    getAttr = $(this).attr('href');
    var toSection = $(getAttr).offset().top - 60;
    $("html, body").animate({scrollTop:toSection}, 1000)
  });
}
//Call Function
scrollToAnyPoint('nav.sticky_nav ul li a');



   AOS.init({disable: 'mobile'}); 
      

$(".arrow-container").click(function() {
    $('html,body').animate({
        scrollTop: $(".choose_us").offset().top},
        'slow');
});


/*
function visible(partial) {
    var $t = partial,
        $w = jQuery(window),
        viewTop = $w.scrollTop(),
        viewBottom = viewTop + $w.height(),
        _top = $t.offset().top,
        _bottom = _top + $t.height(),
        compareTop = partial === true ? _bottom : _top,
        compareBottom = partial === true ? _top : _bottom;

    return ((compareBottom <= viewBottom) && (compareTop >= viewTop) && $t.is(':visible'));

}

*/

/*
$(window).scroll(function(){

  if(visible($('.count-digit')))
    {
      if($('.count-digit').hasClass('counter-loaded')) return;
      $('.count-digit').addClass('counter-loaded');
      
$('.count-digit').each(function () {
  var $this = $(this);
  jQuery({ Counter: 0 }).animate({ Counter: $this.text() }, {
    duration: 5000,
    easing: 'swing',
    step: function () {
      $this.text(Math.ceil(this.Counter));
    }
  });
});
    }
})
*/
  $(document).ready(function() {

$('html, body').animate({scrollTop:10}, '50');	  
	  
});


/*************************************************************************/

	document.addEventListener('wpcf7beforesubmit', function(event) {
    const form = event.target;
    const btn = form.querySelector('input[type="submit"], button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.dataset.originalText = btn.value; // store original text
        btn.value = "Please wait...";
    }
});

// When CF7 finishes (success OR validation error)
document.addEventListener('wpcf7submit', function(event) {
    const form = event.target;
    const btn = form.querySelector('input[type="submit"], button[type="submit"]');
    if (btn) {
        btn.disabled = false;
        btn.value = btn.dataset.originalText; // restore original text
    }
});
