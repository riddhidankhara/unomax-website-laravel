//window.addEventListener('resize', () => {
//    document.querySelector(':root').style
//        .setProperty('--vh', window.innerHeight / 100 + 'px');
//})

(function ($) {
    $(window).on("load", function () {
        $(".distrubutorsDataWrapper").mCustomScrollbar();
    });
})(jQuery);



$(document).ready(function () {

    //        $(function () {
    //            $('.main-links li a[href^="/' + location.pathname.split("/")[1] + '"]').addClass('active');
    //        });

    AOS.init();

    //add class scroll
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('.navbar-default').addClass('removePad');
        } else {
            $('.navbar-default').removeClass('removePad');
        }
    });
    //add class scroll

    $('svg.hamburger').click(function () {
        $('.sidebar-menu-wrapper').addClass('activeMenu');
        $("body").append("<div class='menuOverlay'></div>");
    });

    $(document).on('click', '.menuOverlay', function () {
        $(this).remove();
        $('.sidebar-menu-wrapper').removeClass('activeMenu');
    });

    $('.navbar-nav > li a.navLinks, .closeMenu').on('click', function () {
        $('.sidebar-menu-wrapper').removeClass('activeMenu');
        $('.menuOverlay').remove();
    });

    //smooth scrolling nav
    $('.scrollMousewapper').click(function () {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var $target = $(this.hash);
            $target = $target.length && $target || $('[name=' + this.hash.slice(1) + ']');
            if ($target.length) {
                var targetOffset = $target.offset().top - 10;
                $('html,body')
                    .animate({
                        scrollTop: targetOffset
                    }, 1000);
                return false;
            }
        }
    });
    //smooth scrolling nav

    //Sticky Div

    function sticky_relocate() {
        var window_top = $(window).scrollTop();
        var div_top = $("#sticky-anchor").offset().top - 500;
        if (window_top > div_top) {
            $(".navigation-path").addClass("stick");
        } else {
            $(".navigation-path").removeClass("stick");
        }
    }

    $(function () {
        $(window).scroll(sticky_relocate);
        sticky_relocate();
    });

    //Sticky Div

    //Back To Top

    var btn = $('#button');

    $(window).scroll(function () {
        if ($(window).scrollTop() > 300) {
            btn.addClass('show');
        } else {
            btn.removeClass('show');
        }
    });

    btn.on('click', function (e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, '300');
    });

    //Back To Top

    //home-carousel
    $('.home-carousel').owlCarousel({
        loop: true,
        margin: 0,
        nav: false,
        dots: true,
        animateOut: 'fadeOut',
        autoplay: true,
        //                autoplayTimeout: 2000,
        //        autoplayHoverPause: true,
        slideSpeed: 1000,
        autoPlay: 500,
        //        slideSpeed: 300,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    });

    var owl = $('.owl-carousel');
    owl.on('mouseleave', function (e) {
        var data = $(e.currentTarget).data('owl.carousel');
        //console.log('autoplay:' + data.settings.autoplay + ' autoplayTimeout' + data.settings.autoplayTimeout);
        if (data.settings.autoplay) {
            $(e.currentTarget).trigger('stop.owl.autoplay');
            $(e.currentTarget).trigger('play.owl.autoplay', data.settings.autoplayTimeout);
            //console.log('It is working autoplay:' + data.settings.autoplay + ' autoplayTimeout' + data.settings.autoplayTimeout);
        }
    });

    var block = false;
    $(".owl-dots").mouseenter(function () {
        if (!block) {
            block = true;
            owl.trigger('stop.owl.autoplay')
            block = false;
        }
    });
    $(".owl-dots").mouseleave(function () {
        if (!block) {
            block = true;
            owl.trigger('play.owl.autoplay', [1000])
            block = false;
        }
    });

    //    $('.home-carousel .owl-item').on('mouseover', function (e) {
    //        owl.trigger('play.owl.autoplay');
    //    })
    //    $('.home-carousel .owl-item').on('mouseleave', function (e) {
    //        owl.trigger('stop.owl.autoplay');
    //    })

    $('.teamSlider').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        navText: [
                "<div class='button'><i class='fa fa-angle-left'></i></div>",
                "<div class='button'><i class='fa fa-angle-right'></i></div>"
            ],
        autoplay: true,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
    })
    //home-carousel

    //maxLentgh js news section 
    var maxLength = 46;
    $(".readmore").each(function () {
        var myStr = $(this).text();
        if ($.trim(myStr).length > maxLength) {
            var newStr = myStr.substring(0, maxLength);
            var removedStr = myStr.substring(maxLength, $.trim(myStr).length);
            $(this).empty().html(newStr);
            $(this).append(' <a href="javascript:void(0);" class="read-more">read more...</a>');
            $(this).append('<span class="more-text">' + removedStr + '</span>');
        }
    });
    //maxLentgh js news section 

    $('.selectpicker').selectpicker();

    /*** product Detail slider ***/

    //    $('.slider-for').slick({
    //        arrows: false,
    //        slidesToShow: 5,
    //        infinite: false,
    //        focusOnSelect: true,
    //        //        asNavFor: '.slider-nav,.slider-x',
    //    });
    $('.slider-x').slick({
        arrows: true,
        slidesToShow: 4,
        infinite: false,
        focusOnSelect: true,
        vertical: true,
        verticalSwiping: true,
        asNavFor: '.slider-nav',
        prevArrow: '<div class="slider-arrow slider-prev fa fa-angle-left"></div>',
        nextArrow: '<div class="slider-arrow slider-next fa fa-angle-right"></div>',
    });
    $('.slider-nav').slick({
        arrows: true,
        asNavFor: '.slider-x',
        focusOnSelect: true,
        infinite: false,
        slidesToShow: 1,
        dots: false,
        prevArrow: '<div class="slider-arrow slider-prev fa fa-angle-left"></div>',
        nextArrow: '<div class="slider-arrow slider-next fa fa-angle-right"></div>',
    });

    /*** product Detail slider ***/

    /*** product Detail New slider ***/

    $('.mainProductSlider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        infinite: false,
        fade: true,
        adaptiveHeight: true,
        asNavFor: '.mainProductSliderThumb, .sliderModal, .bodyColorSlider'
    });
    $('.sliderModal').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        autoplay: true,
    });
    $('.bodyColorSlider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        infinite: false,
        fade: true,
        asNavFor: '.mainProductSliderThumb, .sliderModal, .mainProductSlider'
    });

    $('.modal').on('shown.bs.modal', function (e) {
        $('.sliderModal').slick('setPosition');
        $('.wrap-modal-slider').addClass('open');
    });

    $('.slick-slide').on('click', function () {
        var activeIndexSlick = $(this).data('slick-index')

        $('.slideThumbModalBox').removeClass('activeThumb');
        $('.slideThumbModalBox').filter(function () {
            return $(this).data('slide') == activeIndexSlick;
        }).addClass('activeThumb');
    });

    $('a[data-slide]').click(function (e) {
        e.preventDefault();
        var slideno = $(this).data('slide');
        $('.sliderModal').slick('slickGoTo', slideno);
    });

    $('.mainProductSlider').on('afterChange', function (event, slick, currentSlide, nextSlide) {
        // console.log($(slick.$slides.get(currentSlide)).attr('data-slick-index'));
        var activeSlide = $(slick.$slides.get(currentSlide)).attr('data-slick-index')

        // console.log(activeSlide);

        $('.slideThumbModalBox[data-slide=' + (currentSlide + 1) + ']').addClass('activeThumb');
        $('.slideThumbModalBox[data-slide=' + (currentSlide) + ']').removeClass('activeThumb');

        var dataSlide = $('.slideThumbModalBox[data-slide=' + (currentSlide + 1) + ']')

    });



    $('.slideThumbModalBox').on('click', function () {
        $('.slideThumbModalBox').removeClass('activeThumb')
        $(this).addClass('activeThumb')
    });

    //    var slideCount = $(".slide-btn").length;
    //    if (slideCount <= 3) {
    //        // clone element
    //        $(".mainProductSliderThumb.slider").children().clone(true, true).appendTo(".mainProductSliderThumb.slider");
    //    }

    //    if (slideCount <= 2) {
    //
    //        $(".slide-btn").parents('.mainProductSliderThumbWrapper').addClass('width-70')
    //
    //        $('.mainProductSliderThumb').slick({
    //            slidesToShow: 2,
    //            infinite: true,
    //            slidesToScroll: 1,
    //            centerMode: false,
    //            //        arrows: false,
    //            nextArrow: '<button class="slick-next"><i class="fa fa-angle-right"></i></button>',
    //            prevArrow: '<button class="slick-prev"><i class="fa fa-angle-left "></i></button>',
    //            margin: 10,
    //            asNavFor: '.mainProductSlider, .bodyColorSlider',
    //            focusOnSelect: true,
    //        });
    //    } else {
    //        $('.mainProductSliderThumb').slick({
    //            slidesToShow: 3,
    //            infinite: true,
    //            slidesToScroll: 1,
    //            centerMode: false,
    //            //        arrows: false,
    //            nextArrow: '<button class="slick-next"><i class="fa fa-angle-right"></i></button>',
    //            prevArrow: '<button class="slick-prev"><i class="fa fa-angle-left "></i></button>',
    //            margin: 10,
    //            asNavFor: '.mainProductSlider, .bodyColorSlider',
    //            focusOnSelect: true,
    //        });
    //    }

    $('.mainProductSliderThumb').slick({
        slidesToShow: 3,
        infinite: false,
        slidesToScroll: 1,
        centerMode: false,
        //        arrows: false,
        nextArrow: '<button class="slick-next"><i class="fa fa-angle-right"></i></button>',
        prevArrow: '<button class="slick-prev"><i class="fa fa-angle-left "></i></button>',
        margin: 10,
        asNavFor: '.mainProductSlider, .sliderModal, .bodyColorSlider',
        focusOnSelect: true,
        //        responsive: [{
        //                breakpoint: 0,
        //                settings: {
        //                    centerMode: true,
        //                    slidesToShow: 3,
        //                    slidesToScroll: 1,
        //                    infinite: true,
        //                    dots: true
        //                }
        //                    },
        //            {
        //                breakpoint: 600,
        //                settings: {
        //                    slidesToShow: 3,
        //                    slidesToScroll: 1
        //                }
        //                    },
        //            {
        //                breakpoint: 1000,
        //                settings: {
        //                    slidesToShow: 3,
        //                    slidesToScroll: 1,
        //                    centerMode: true,
        //                }
        //                }
        //            ]
    });

    //        $('.next - arrow - slick').on('click', function () {
    //            $('.mainProductSliderThumb').slick('slickNext');
    //        });
    //        $('.prev-arrow-slick').on('click', function () {
    //            $('.mainProductSliderThumb').slick('slickPrev');
    //        });

    /*** product Detail New slider ***/


    //    $('.slideThumbModalBox img').on('click', function () {
    //        var img = $(this).attr('src');
    //        console.log(img);
    //        $('.zoom').css('background-image', 'url("' + img + '")');
    //    });

    //    $(".zoom").mousemove(function (e) {
    //        zoom(e);
    //    });
    //
    //    function zoom(e) {
    //        var x, y;
    //        var zoomer = e.currentTarget;
    //        if (e.offsetX) {
    //            offsetX = e.offsetX;
    //        } else {
    //            offsetX = e.touches[0].pageX;
    //        }
    //
    //        if (e.offsetY) {
    //            offsetY = e.offsetY;
    //        } else {
    //            offsetX = e.touches[0].pageX;
    //        }
    //        x = offsetX / zoomer.offsetWidth * 100;
    //        y = offsetY / zoomer.offsetHeight * 100;
    //        zoomer.style.backgroundPosition = x + '% ' + y + '%';
    //    }

    $('[data-fancybox="gallery"]').fancybox({
        // Options will go here
    });




    /*** swiper slider ***/

    // Params
    var sliderSelector = '.swiper-container',
        options = {
            init: false,
            loop: true,
            speed: 800,
            slidesPerView: 2, // or 'auto'
            // spaceBetween: 10,
            centeredSlides: true,
            effect: 'coverflow', // 'cube', 'fade', 'coverflow',
            //        autoplay: {
            //            delay: 2500,
            //            disableOnInteraction: false,
            //        },
            coverflowEffect: {
                rotate: 50, // Slide rotate in degrees
                stretch: 15, // Stretch space between slides (in px)
                depth: 100, // Depth offset in px (slides translate in Z axis)
                modifier: 1, // Effect multipler
                slideShadows: true, // Enables slides shadows
            },
            grabCursor: true,
            parallax: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                1024: {
                    slidesPerView: 1,
                    spaceBetween: 0
                }
            },

            on: {
                imagesReady: function () {
                    this.el.classList.remove('loading');
                }
            }
        };
    var mySwiper = new Swiper(sliderSelector, options);

    mySwiper.init();

    $(".swiper-container").hover(function () {
        (this).swiper.autoplay.stop();
    }, function () {
        (this).swiper.autoplay.start();
    });
    /*** swiper slider ***/


});
