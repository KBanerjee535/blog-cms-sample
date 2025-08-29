'use strict';
jQuery(document).ready(function ($) {
  /* Product details -->> Accordion section */
  if ($('.accordion-pet-wrapper').length) {
    $('.accordion-lists .card:first-child').addClass('active');
    $('.accordion-lists .card:first-child .collapse').addClass('show');
    $('.image-wrapper .acc-img:first-child').addClass('show');
    $('.card-header').on('click', function () {
      var head_id = $(this).attr('id');
      $('.card-header').parent().removeClass('active');
      $(this).parent().addClass('active');
      $('.acc-img').not('#' + head_id).removeClass('show');
      $('#' + head_id + '.acc-img').addClass('show');
    });
  }

  /* Product details -->> Accordion section(END) */
  /**Waypoint Add***/
  if ($(window).width() > 1199) {
    if ($('.home-banner').length) {
      $(".home-banner .banner-title").waypoint(function () {
        $(".home-banner .banner-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".home-banner .banner-text").waypoint(function () {
        $(".home-banner .banner-text").addClass('fadeIn').css({
          'animation-delay': ".8s"
        });
      }, { offset: '100%' });
      $(".home-banner .wp-block-button__link").waypoint(function () {
        $(".home-banner .wp-block-button__link").addClass('fadeIn').css({
          'animation-delay': "1.2s"
        });
      }, { offset: '100%' });
    }
    if ($('.al-loc-text').length) {
      $(".al-loc-text .loc-title").waypoint(function () {
        $(".al-loc-text .loc-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".al-loc-text .loc-title1").waypoint(function () {
        $(".al-loc-text .loc-title1").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".al-loc-text .loc-text").waypoint(function () {
        $(".al-loc-text .loc-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $(".home-al-location .hanging-image").waypoint(function () {
        $(".home-al-location .hanging-image").addClass('fadeIn').css({
          'animation-delay': "1.2s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-water-proof.home-al-location').length) {
      $('.home-water-proof.home-al-location').waypoint(function () {
        $(".home-water-proof.home-al-location").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-animated-doggy').length) {
      $(".point-text.p1").waypoint(function () {
        $(".point-text.p1").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".point-text.p2").waypoint(function () {
        $(".point-text.p2").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $(".point-text.p3").waypoint(function () {
        $(".point-text.p3").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $(".point-text.p4").waypoint(function () {
        $(".point-text.p4").addClass('fadeIn').css({
          'animation-delay': "1.3s"
        });
      }, { offset: '100%' });
      $(".home-animated-doggy .protect-title").waypoint(function () {
        $(".home-animated-doggy .protect-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".home-animated-doggy .protect-text").waypoint(function () {
        $(".home-animated-doggy .protect-text").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-phone-alerts').length) {
      $(".home-phone-alerts .alert-title").waypoint(function () {
        $(".home-phone-alerts .alert-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $(".home-phone-alerts .alert-title1").waypoint(function () {
        $(".home-phone-alerts .alert-title1").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $(".home-phone-alerts .alert-types").waypoint(function () {
        $(".home-phone-alerts .alert-types").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $(".home-phone-alerts .alert-text").waypoint(function () {
        $(".home-phone-alerts .alert-text").addClass('fadeIn').css({
          'animation-delay': "1.4s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-built').length) {
      $('.home-built .sec-title').waypoint(function () {
        $(".home-built .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.home-built .sec-title1').waypoint(function () {
        $(".home-built .sec-title1").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $('.home-built .sec-text').waypoint(function () {
        $(".home-built .sec-text").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-pet-fits').length) {
      $('.home-pet-fits .pet-title').waypoint(function () {
        $(".home-pet-fits .pet-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.home-pet-fits .twocol-rightcircle').waypoint(function () {
        $(".home-pet-fits .twocol-rightcircle").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $('.home-pet-fits .pet-text-detail').waypoint(function () {
        $(".home-pet-fits .pet-text-detail").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $('.home-pet-fits .threecol-topics').waypoint(function () {
        $(".home-pet-fits .threecol-topics").addClass('fadeIn').css({
          'animation-delay': "1.2s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-orange-battery').length) {
      $('.home-orange-battery .sec-title').waypoint(function () {
        $(".home-orange-battery .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.home-orange-battery .sec-title1').waypoint(function () {
        $(".home-orange-battery .sec-title1").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $('.home-orange-battery .sec-text').waypoint(function () {
        $(".home-orange-battery .sec-text").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-risk-sec').length) {
      $('.home-risk-sec .sec-title').waypoint(function () {
        $(".home-risk-sec .sec-title").addClass('fadeInUp').css({
          'animation-delay': "o.5s"
        });
      }, { offset: '100%' });
      $('.home-risk-sec .sec-text').waypoint(function () {
        $(".home-risk-sec .sec-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-customers').length) {
      $('.home-customers .ze-cpt-testimonials-list').addClass('animated');
      $('.home-customers .ze-cpt-testimonials-list').waypoint(function () {
        $(".home-customers .ze-cpt-testimonials-list").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $('.home-customers .ze-cpt-testimonials-list:nth-child(2)').waypoint(function () {
        $(".home-customers .ze-cpt-testimonials-list:nth-child(2)").addClass('fadeIn').css({
          'animation-delay': "1.4s"
        });
      }, { offset: '100%' });
      $('.home-customers .ze-cpt-testimonials-list:nth-child(3)').waypoint(function () {
        $(".home-customers .ze-cpt-testimonials-list:nth-child(3)").addClass('fadeIn').css({
          'animation-delay': "1.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-slider-insta').length) {
      $('.home-slider-insta .sec-title').waypoint(function () {
        $(".home-slider-insta .sec-title").addClass('fadeInUp').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.home-slider-insta .sec-text').waypoint(function () {
        $(".home-slider-insta .sec-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.home-pet-appl').length) {
      $('.home-pet-appl .sec-title').waypoint(function () {
        $(".home-pet-appl .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.home-pet-appl .sec-title1').waypoint(function () {
        $(".home-pet-appl .sec-title1").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $('.home-pet-appl .box-text').waypoint(function () {
        $(".home-pet-appl .box-text").addClass('fadeIn').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $('.home-pet-appl .apps-image').waypoint(function () {
        $(".home-pet-appl .apps-image").addClass('fadeIn').css({
          'animation-delay': "1.2s"
        });
      }, { offset: '100%' });
      $(".home-pet-appl .left-image").waypoint(function () {
        $(".home-pet-appl .left-image").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.single-product .product_title').length) {
      $(".single-product .product_title").waypoint(function () {
        $(".single-product .product_title").addClass('fadeInUp').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.woocommerce-product-details__short-description').length) {
      $(".woocommerce-product-details__short-description li").waypoint(function () {
        $(".woocommerce-product-details__short-description li").addClass('fadeInUp').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $(".woocommerce-product-details__short-description li:nth-child(2)").waypoint(function () {
        $(".woocommerce-product-details__short-description li:nth-child(2)").addClass('fadeInUp').css({
          'animation-delay': "1s"
        });
      }, { offset: '100%' });
      $(".woocommerce-product-details__short-description li:nth-child(3)").waypoint(function () {
        $(".woocommerce-product-details__short-description li:nth-child(3)").addClass('fadeInUp').css({
          'animation-delay': "1.3s"
        });
      }, { offset: '100%' });
      $(".woocommerce-product-details__short-description li:nth-child(4)").waypoint(function () {
        $(".woocommerce-product-details__short-description li:nth-child(4)").addClass('fadeInUp').css({
          'animation-delay': "1.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.accordion-tags').length) {
      $('.accordion-tags .sec-title').waypoint(function () {
        $(".accordion-tags .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.accordion-tags .sec-text').waypoint(function () {
        $(".accordion-tags .sec-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.product-subscription-plan').length) {
      $('.product-subscription-plan .sec-title').waypoint(function () {
        $(".product-subscription-plan .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.product-subscription-plan .content-text').waypoint(function () {
        $(".product-subscription-plan .content-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.technical-specification-list .table').length) {
      $('.technical-specification-list .table td').waypoint(function () {
        $(".technical-specification-list .table td").addClass('animated fadeInUp').css({
          'animation-delay': "0.6s"
        });
      }, { offset: '100%' });
    }
    if ($('.product-specification-list .table').length) {
      $('.product-specification-list .table td').waypoint(function () {
        $(".product-specification-list .table td").addClass('animated fadeInUp').css({
          'animation-delay': "0.6s"
        });
      }, { offset: '100%' });
    }
    if ($(".sec__tttag--content").length) {
      $('.sec__tttag--content .sec-title').waypoint(function () {
        $(".sec__tttag--content .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
      $('.sec__tttag--content .sec-text').waypoint(function () {
        $(".sec__tttag--content .sec-text").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.sec__tthumans--header').length) {
      $('.sec__tthumans--header .sec-title').waypoint(function () {
        $(".sec__tthumans--header .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.sec__ttadvisors--header .sec__ttadvisors--header').length) {
      $('.sec__ttadvisors--header .sec__ttadvisors--header').waypoint(function () {
        $(".sec__ttadvisors--header .sec__ttadvisors--header").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.sec__ttprototype--imgbox').length) {
      $('.sec__ttprototype--imgbox .left-image').waypoint(function () {
        $(".sec__ttprototype--imgbox .left-image").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
      $('.sec__ttprototype--imgbox .right-image').waypoint(function () {
        $(".sec__ttprototype--imgbox .right-image").addClass('fadeIn').css({
          'animation-delay': "0.8s"
        });
      }, { offset: '100%' });
    }
    if ($('.works-banner-sec').length) {
      $('.works-banner-sec .sec-title').waypoint(function () {
        $(".works-banner-sec .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
    if ($('.works-contact-info').length) {
      $('.works-contact-info .sec-title').waypoint(function () {
        $(".works-contact-info .sec-title").addClass('fadeIn').css({
          'animation-delay': "0.5s"
        });
      }, { offset: '100%' });
    }
  }

  /**Waypoint Add(END)***/
  /**Ripples JS**/
  if ($('.home-water-proof').length) {
    $('.home-water-proof .large-image').ripples({
      resolution: 256,
      perturbance: 0.02,
    });
  }
  /**Ripples JS(END)**/
  //Support page sticky sidebar
  if ($(".link-wrapper").length) {
		if ($(window).width() > 768) {
			var offset = $(".link-wrapper").offset();
			var topPadding = 15;
			$(window).scroll(function () {
				if ($(window).scrollTop() > offset.top) {
					$(".link-wrapper").addClass('fixed-pos');
				} else {
					$(".link-wrapper").removeClass('fixed-pos');
				};
			});
		}
	}





  //Support page sticky sidebar(END)

  //Prevent scroll when update cart page
  if ($(".woocommerce-cart").length) {
    $(document).ajaxComplete(function () {
      if ($('body').hasClass("woocommerce-cart")) {
        $('html, body').stop();
      }
    });
  }

  //Prevent scroll when update cart page(END)

  // About page animation
  // How it works page block
  if ($('.popup-youtube, .wp-block-lazyblock-how-it-works-block').length) {
    loadjs([theme_url + '/js/vendor/jquery.magnific-popup.min.js',], 'magnific-popup', {
      async: true,
      numRetries: 3,
      returnPromise: false
    });
    loadjs.ready('magnific-popup', {
      success: function () {


        $('.popup-youtube').magnificPopup({
          type: 'iframe',
          mainClass: 'mfp-fade',
          removalDelay: 300,
          fixedContentPos: true
        });

        $('.wp-block-lazyblock-how-it-works-block a').magnificPopup({
          type: 'iframe',
          mainClass: 'mfp-fade',
          removalDelay: 300,
          fixedContentPos: true
        });
      }
    });
  }
  // end about page popup



  $('.arrow-anchor').click(function () {
    $(this).parent('li').find('.sub-menu ').css('display', 'block');
  });
  // writte theme script
  /*------------------------ Single Post Like ----------------------------*/
  $('.wpautomate-like-post').on('click', function () {
    var post_id = $(this).data('src');
    var data = {
      action: 'postLike',
      post_id: post_id
    };

    $.post(sitesettings.ajaxurl, data, function (res) {
      var like_obj = JSON.parse(res);
      $('.like_count').html(like_obj.total);
      if (like_obj.flag == '0') {
        $('.wpautomate-like-post').addClass('liked');
      } else {
        $('.wpautomate-like-post').removeClass('liked');
      }
    });
  });
  $('.author-follow').on('click', function () {
    var author_id = $(this).data('author');
    var data = {
      action: 'authorFollower',
      author_id: author_id
    };
    $.post(sitesettings.ajaxurl, data, function (res) {
      var like_obj = JSON.parse(res);
      $('.author-follow-count').html(like_obj.total);
      if (like_obj.flag == '0') {
        $('.author-follow').addClass('followed');
      } else {
        $('.author-follow').removeClass('followed');
      }
    });
  });
  /*---------- Loader -------------*/
  var hideLoader = function () {
    $('body').removeClass('wpautomate-loading');
    $('.loader-wrapper').fadeOut();
  };
  if ($('.wpautomate-loading').length) {
    $(window).on('load', hideLoader);
  }

  $('.search-link').on('click', function () {
    $('.search-loader-wrapper').fadeIn();
    $('.search-loader-wrapper .search-field').focus();
  });
  $('.search-loader-wrapper').on('click', function () {
    $('.search-loader-wrapper .search-field').val('');
    $('.search-loader-wrapper').fadeOut();
  });

  /**************  POST FORMAT SCRIPT STARTS *******/
  $('.wpautomate-gallery-format').each(function () {
    $(this).slick({
      slidesToShow: 1,
      nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
      prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>',
      arrows: true,
      //dots:true,
      responsive: [
        {
          breakpoint: 992,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 768,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 480,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        }
      ]
    });
  });
  $('.single-wpautomate-gallery-format').each(function () {
    $(this).slick({
      slidesToShow: 1,
      nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
      prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>',
      arrows: true,
      adaptiveHeight: true,
      responsive: [
        {
          breakpoint: 992,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    });
  });

  /**************  POST FORMAT SCRIPT ENDSS *******/
  /*--------------- Go to top button  ------------------*/
  var breakpoints = {
    xs: 480,
    xsMin: 479,
    sm: 480,
    smMin: 479,
    md: 992,
    mdMin: 991,
    lg: 1200,
    lgMin: 1159
  };
  var $wWidth = $(window).width();
  var goup = {
    button: $('.scrollToTop'),
    pageHeight: $('body').height(),
    isShown: false,
    onScroll: function () {
      var check = $('body').scrollTop() > goup.pageHeight / 4;
      if (check && !goup.isShown) {
        goup.button.fadeIn();
        goup.isShown = true;
      } else if (!check && goup.isShown) {
        goup.button.fadeOut();
        goup.isShown = false;
      }
    },
    onClick: function () {
      $('html, body').animate({ scrollTop: 0 });
    }
  };
  if (goup.button.length && $wWidth > breakpoints.md) {
    $(window).on('scroll', goup.onScroll);
    goup.button.on('click', goup.onClick);
  }
  $(window).on('scroll', function () {
    if ($(window).scrollTop() > $('body').height() / 4) {
      $('.scrollToTop').addClass('show');
    } else {
      $('.scrollToTop').removeClass('show');
    }
  });
  /******* FOR MASONRY LAYOUTS IN ARCHIVE PAGES *****/
  $(window).on('load', function () {
    $('.wpautomate-post-list-masonry').isotope({
      itemSelector: 'article.post',
      percentPosition: true
    });
  });

  $('.wpautomate-ajax-loadmore').on('click', function (e) {
    if ($('.wpautomate-post-list-masonry').length) {
      alert('Not Worked with masonry layout');
      return;
    }
    e.preventDefault();
    var post_per_page = $(this).data('per-page');
    var offset = $(this).data('offset');
    var data = { action: 'ajaxLoadPosts', offset: offset, post_per_page: post_per_page };
    $('.wpautomate-gallery-format').slick('unslick');
    $('.load-more').removeClass('load-more-spinner');
    $('.load-more-text').hide();
    $.post(sitesettings.ajaxurl, data, function (res) {
      var result = jQuery.parseJSON(res);
      var new_offset = offset + post_per_page;
      if (result.status == 1) {
        $('.post-list').append(result.output);
        $('.wpautomate-ajax-loadmore').data('offset', new_offset);
      } else {
        $('.post-list').append(result.output).fadeIn('slow', function () {
          $('.no-post-data').fadeOut('slow');
        });
        $('.wpautomate-ajax-loadmore').hide();
      }
      $('.load-more').addClass('load-more-spinner');
      $('.load-more-text').show();

      /****** GALLERY FORMAT RE-INTIALIZED ***/
      $('.wpautomate-gallery-format').each(function () {
        $(this).slick({
          slidesToShow: 1,
          nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
          prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>',
          arrows: true,
          //dots:true,
          responsive: [
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 1
              }
            },
            {
              breakpoint: 768,
              settings: {
                arrows: false,
                slidesToShow: 1
              }
            },
            {
              breakpoint: 480,
              settings: {
                arrows: false,
                slidesToShow: 1
              }
            }
          ]
        });
      });
    });
    //console.log(post_per_page);
  });

  /**** INFINITE SCROLL STARTS **/
  $('.post-list').append('<span class="load-more"></span>');
  var button = $('.post-list .load-more');
  var page = 2;
  var loading = false;
  var scrollHandling = {
    allow: true,
    reallow: function () {
      scrollHandling.allow = true;
    },
    delay: 400 //(milliseconds) adjust to the highest acceptable value
  };
  $(window).on('scroll', function () {
    if (!$('.pagination-block').hasClass('pagination-style-4')) {
      return;
    }
    if (!loading && scrollHandling.allow) {
      scrollHandling.allow = false;
      setTimeout(scrollHandling.reallow, scrollHandling.delay);
      var offset = $(button).offset().top - $(window).scrollTop();
      if (1000 > offset) {
        var post_per_page = $('.wpautomate-ajax-infinite').data('per-page');
        var page_offset = $('.wpautomate-ajax-infinite').data('offset');
        var data = { action: 'ajaxLoadPosts', offset: page_offset, post_per_page: post_per_page };
        var new_offset = page_offset + post_per_page;
        $('.wpautomate-ajax-infinite').data('offset', new_offset);
        loading = true;
        $('.infinite-load').removeClass('load-more-spinner');
        $.post(sitesettings.ajaxurl, data, function (res) {
          var result = jQuery.parseJSON(res);

          if (result.status == 1) {
            $('.post-list').append(result.output);
            $('.post-list').append(button);
            page = page + 1;
            loading = false;
          } else {
            $('.post-list').append(result.output).fadeIn('slow', function () {
              $('.no-post-data').fadeOut(5000);
            });
          }
          $('.infinite-load').addClass('load-more-spinner');
          if ($('.wpautomate-gallery-format').length) {
            $('.wpautomate-gallery-format').each(function () {
              $(this).slick({
                slidesToShow: 1,
                nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
                prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>',
                arrows: true,
                //dots:true,
                responsive: [
                  {
                    breakpoint: 992,
                    settings: {
                      slidesToShow: 1
                    }
                  },
                  {
                    breakpoint: 768,
                    settings: {
                      arrows: false,
                      slidesToShow: 1
                    }
                  },
                  {
                    breakpoint: 480,
                    settings: {
                      arrows: false,
                      slidesToShow: 1
                    }
                  }
                ]
              });
            });
          }
        }).fail(function (xhr, textStatus, e) {
          // console.log(xhr.responseText);
        });
      }
    }
  });
  /* adding arrow for sub menu in main navigation menu */
  if ($('.main-navigation').length) {
    var upperMenu = $('.main-navigation li');
    var lowerMenu = $('.sub-menu');
    var lowerMenu1 = $('.children');
    $(upperMenu).has(lowerMenu).prepend('<span class="wpautomate wpautomate-down-arrow arrow-anchor"></span>');
    $(upperMenu).has(lowerMenu1).prepend('<span class="wpautomate wpautomate-down-arrow arrow-anchor"></span>');

    $('.nav-toggle').on('click', function () {
      $(this).toggleClass('is-active');
      $(this).parent().find('.mob-menu').toggleClass('mobile-nav');
      $('body').toggleClass('wrap-overflow');
    });
    if ($(window).width() < 991) {
      // var parentMenu = $('.main-navigation li li');
      // $(parentMenu).has(lowerMenu).prepend('<span class="wpautomate wpautomate-down-arrow arrow-anchor"></span>');
      $('.arrow-anchor').on('click', function () {
        $(this).toggleClass('wpautomate-up-arrow');
        $(this).toggleClass('wpautomate-down-arrow');
        $(this).siblings('.sub-menu').slideToggle();
      });
    }
  }

  /* sticky header js */
  if ($('.sticky-menu').length) {
    var navbarHeight = $('.sticky-menu').outerHeight();
    var topPos = $('.site-content').offset().top;
    var stickyStopPos = $('.site-content').outerHeight(true);
    var scrolltopWindow;
    var diff = stickyStopPos - topPos;
    $(window).on('scroll', function () {
      scrolltopWindow = $(window).scrollTop();

      if (scrolltopWindow <= diff) {
        if (scrolltopWindow > navbarHeight) {
          $('.sticky-menu').addClass('fixed-menu');
        } else {
          $('.sticky-menu').removeClass('fixed-menu');
        }
      } else {
        $('.sticky-menu').removeClass('fixed-menu');
      }
    });
  }

  /**** INFINITE SCROLL ENDS **/
  /**** SETTINGS IDEBAR STARTS ***/
  $('.wpautomate-settings-click').on('click', function () {
    $('.demo-panel').toggleClass('add-demos');
  });
  /**** SETTINGS IDEBAR ENDS ***/
  /**** Adding wrapper to select box in widget area ****/
  if ($('.widget').length) {
    $('select').each(function () {
      $(this).wrap('<div class="widget-select-wrapper"></div>');
    });
  }
  /*** Product box equal height ***/
  if ($('.salon-demo.woocommerce .products .product').length) {
    $('.salon-demo.woocommerce .products .product').matchHeight({
      byRow: true
    });
  }
  /**Product gallery image slider**/
  if ($('.flex-viewport').length) {
    $('.flex-control-nav').flexslider({
      animation: "slide",
      controlNav: false,
      animationLoop: false,
      slideshow: false,
      itemWidth: 210,
      itemMargin: 5,
      asNavFor: '.flex-viewport'
    });
    $('.flex-viewport').flexslider({
      animation: "slide",
      controlNav: false,
      animationLoop: false,
      slideshow: false,
      sync: ".flex-control-nav"
    });
  }
  /**Product gallery image slider(END)**/
  /**** Video popup on How It Works page ****/
  // if ($('.how-it-workss').length) {
  // 	$(".ghostkit-video").modalVideo();

  // }
  var browserName = ('' + bowser.name).replace(' ', '_').toLocaleLowerCase();
  var browserVersion = browserName + '-' + bowser.version;

  $('body').addClass(browserName + ' ' + browserVersion);

});

function wpautomateShare(sociallink, url) {
  if (url == '') {
    url = location.href;
  }
  switch (sociallink) {
    case 'twitter':
      window.open(
        'http://twitter.com/intent/tweet?text=' + jQuery('.title-content h2').text() + ' ' + url,
        'twitterWindow',
        'width=650,height=350'
      );
      break;
    case 'fb':
      window.open(
        'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url),
        'facebookWindow',
        'width=650,height=350'
      );
      break;
    case 'pinterest':
      window.open(
        'http://pinterest.com/pin/create/bookmarklet/?media=' +
        jQuery('.begin-content img').first().attr('src') +
        '&description=' +
        jQuery('.title-content h2').text() +
        ' ' +
        encodeURIComponent(url),
        'pinterestWindow',
        'width=750,height=430, resizable=1'
      );
      break;
    case 'gp':
      window.open(
        'https://plus.google.com/share?url=' + encodeURIComponent(url),
        'googleWindow',
        'width=500,height=500'
      );
      break;
    case 'linkedin':
      window.open(
        'http://www.linkedin.com/shareArticle?mini=true&url=' +
        encodeURIComponent(location.href) +
        '&title=' +
        jQuery('h1').text(),
        'linkedinWindow',
        'width=650,height=450, resizable=1'
      );
      break;
    case 'instagram':
      window.open(
        'https://www.instagram.com/?hl=en=' +
        encodeURIComponent(location.href) +
        '&title=' +
        jQuery('h1').text(),
        'instagramWindow',
        'width=950,height=950, resizable=1'
      );
      break;
  }
  return false;
} //end of function

jQuery(window).scroll(function () {
  var scroll = jQuery(window).scrollTop();
  if (scroll >= 1250) {
    if (jQuery('.home-our-services-wrapper').hasClass('darkHeader')) {
    } else {
      jQuery('.home-our-services-wrapper').addClass('darkHeader');
    }
  }
});

function myFunction() {
  var input, filter, ul, li, a, i, txtValue;
  input = document.getElementById('search-cat');
  filter = input.value.toUpperCase();
  ul = document.getElementById('subcategory');
  li = ul.getElementsByTagName('li');
  for (i = 0; i < li.length; i++) {
    a = li[i].getElementsByTagName('a')[0];
    txtValue = a.textContent || a.innerText;
    if (txtValue.toUpperCase().indexOf(filter) > -1) {
      li[i].style.display = '';
    } else {
      li[i].style.display = 'none';
    }
  }
}

// jQuery(document).ready(function() {
// 	jQuery('.blog-banners').slick({  arrows: false,dots:true
// 	});
// });

// jQuery extend functions for popup
jQuery(document).ready(
  (function ($) {
    $('.modal-toggle').on('click', function (e) {
      e.preventDefault();
      $('.modals').toggleClass('is-visible');
      $('.modal-transition').css('opacity', 1);
    });
  })(jQuery)
);

jQuery(window).on('load', function () {
  function resizeGridItem(item) {
    var grid = document.getElementsByClassName('grid')[0];
    var rowHeight = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-auto-rows'));
    var rowGap = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-row-gap'));
    var rowSpan = Math.ceil(
      (item.querySelector('.content').getBoundingClientRect().height + rowGap) / (rowHeight + rowGap)
    );
    item.style.gridRowEnd = 'span ' + rowSpan;
  }

  function resizeAllGridItems() {
    var allItems = document.getElementsByClassName('item');
    for (x = 0; x < allItems.length; x++) {
      resizeGridItem(allItems[x]);
    }
  }

  function resizeInstance(instance) {
    var item = instance.elements[0];
    resizeGridItem(item);
  }

  window.onload = resizeAllGridItems();
  window.addEventListener('resize', resizeAllGridItems);

  var allItems = document.getElementsByClassName('item');
  for (var x = 0; x < allItems.length; x++) {
    imagesLoaded(allItems[x], resizeInstance);
  }


});

jQuery('.exTab2 li').click(function () {
  function resizeGridItem(item) {
    var grid = document.getElementsByClassName('grid')[0];
    var rowHeight = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-auto-rows'));
    var rowGap = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-row-gap'));
    var rowSpan = Math.ceil(
      (item.querySelector('.content').getBoundingClientRect().height + rowGap) / (rowHeight + rowGap)
    );
    item.style.gridRowEnd = 'span ' + rowSpan;
  }

  function resizeAllGridItems() {
    var allItems = document.getElementsByClassName('item');
    for (x = 0; x < allItems.length; x++) {
      resizeGridItem(allItems[x]);
    }
  }

  function resizeInstance(instance) {
    var item = instance.elements[0];
    resizeGridItem(item);
  }

  window.onload = resizeAllGridItems();
  window.addEventListener('resize', resizeAllGridItems);

  var allItems = document.getElementsByClassName('item');
  for (var x = 0; x < allItems.length; x++) {
    imagesLoaded(allItems[x], resizeInstance);
  }
});

jQuery(document).ready(function ($) {
  $('.question-title').on('click', function () {
    $(this).next().slideToggle();
  })
})

jQuery(window).load(function () {
  if (jQuery('.single-product .woocommerce-notices-wrapper')) {
    setTimeout(function () {
      jQuery('.single-product .woocommerce-notices-wrapper').fadeOut();
    }, 3000);
  }

});