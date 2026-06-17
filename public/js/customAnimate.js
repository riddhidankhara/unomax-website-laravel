//$(window).on('load', function () {
//
//    $('#section-loading').fadeOut();
//
//
//    var controller = new ScrollMagic.Controller()
//
//    TweenMax.to('.logo', 1, {
//        y: 0,
//        opacity: 1,
//        //        ease: Expo.easeInOut
//    })
//
//    TweenMax.staggerTo('.main-links li', 1, {
//        y: 0,
//        opacity: 1,
//        //        ease: Expo.easeInOut
//    }, 0.2);
//});


var masterTimeline = new TimelineMax({
        paused: true
    }),
    tl1 = new TimelineMax(),
    tl2 = new TimelineMax()
tl3 = new TimelineMax(),
    tl4 = new TimelineMax()


tl1.to('.logo', 1, {
    y: 0,
    opacity: 1,
    //        ease: Expo.easeInOut
});

tl1.staggerTo('.main-links li.animateLink', 1, {
    y: 0,
    opacity: 1,
    //        ease: Expo.easeInOut
}, 0.2);


tl2.to('.global-section h1', 1, {
    y: 0,
    delay: 1,
    opacity: 1,
    //        ease: Expo.easeInOut
});

tl2.to('.global-section .breadcrumb-section span', 1, {
    y: 0,
    opacity: 1,
    //        ease: Expo.easeInOut
});

tl3.staggerTo(' .newsBox, .contactBlocks, .productsBox, .productListBox', 1, {
    y: 0,
    delay: 1,
    opacity: 1,
    //        ease: Expo.easeInOut
}, 0.3);

tl4.to('.contact-block', 1, {
    y: 0,
    opacity: 1,
    //        ease: Expo.easeInOut
});


masterTimeline.add([tl1, tl2, tl3]);

$(window).on('load', function () {
    setTimeout(function () {
        $('#section-loading').fadeOut('slow');

        masterTimeline.play();

    }, 2000)
    //    $('#section-loading').fadeOut();
});
