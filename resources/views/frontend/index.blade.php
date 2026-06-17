@extends('layouts.app')
@section('content')
<!-- homeBannerWrapper -->
<style type="text/css">
.hiddenClickablediv {
    position: absolute;
    width: 40%;
    left: 0;
    bottom: 9%;
    background-color: transparent;
    height: 40px;
}

.hiddenClickablediv a {
    display: block;
    height: 100%;
}

.navbar-default {
    background-color: transparent;
}

.removePad {
    background-color: rgba(0, 0, 0, 0.8);
}
</style>
<!-- homeBannerWrapper -->
<div class="homeBannerWrapper">
    <div class="carousel-wrap">
        <div class="home-carousel owl-carousel hidden-xs">
            <!-- <div class="item">
                <img src="{{asset('img/banner-assets/2.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>liquid ball point pen</h2>
                    <h1>Ultron fusion Grip 3x</h1>
                    <p>Futuristic double injected mould design, for the most superior grip and comfortable gliding experience. And gives you 3X writing compared to other ordinary pens.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/product/liquid-ball-point-pens/ultron-fusion-grip-3x">Explore Now</a>
                        </div>
                    </div>
                </div>

                <div class="penImg one">
                    <img src="{{asset('img/banner-assets/fusion.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div> -->

            <div class="item firstItem">
                <img src="{{asset('img/banner-assets/1.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>liquid ball point pen</h2>
                    <h1>ultron 2x</h1>
                    <p>For the smoothest gliding experience! You don’t just write, you glide. It gives you a 2X writing
                        compared to other ordinary pens.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/product/liquid-ball-point-pens/ultron-2x">Explore Now</a>
                        </div>
                    </div>
                </div>

                <div class="penImg three">
                    <img src="{{asset('img/banner-assets/ultron-new-updated.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>

            <div class="item ">
                <img src="{{asset('img/banner-assets/6.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>Gel Pen</h2>
                    <h1>Geltron</h1>
                    <p>Best of both the worlds, writing quality of a fountain pen & smooth gliding of ball points. Ideal
                        for students who want high quality & fast writing.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/product/gel-pens/geltron">Explore Now</a>
                        </div>
                    </div>
                </div>

                <div class="penImg three">
                    <img src="{{asset('img/banner-assets/geltron.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>

            <div class="item firstItem">
                <img src="{{asset('img/banner-assets/2.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>Fountain Pen</h2>
                    <h1>ICON</h1>
                    <p>Elevate your writing with our meticulously crafted pen: designer metal clip, stainless steel nib
                        with iridium tip, and advanced free ink system. Enjoy uninterrupted writing with our jumbo-
                        sized cartridge for extended sessions.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/product/fountain-pens/icon">Explore Now</a>
                        </div>
                    </div>
                </div>

                <div class="penImg three">
                    <img src="{{asset('img/banner-assets/IconPenBanner.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>
        </div>

        <div class="home-carousel owl-carousel" style="display:none">
            <div class="item">
                <img src="{{asset('img/banner-assets/2.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>liquid ball point pen</h2>
                    <h1>Ultron Fusion Grip<small>3X</small></h1>
                    <p>Futuristic double injected molding design, for the most superior grip and comfortable gliding
                        experiance. And gives you 3X writing compared to other ordinary pens.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/products">Explore Now</a>
                        </div>

                        <!--
                        <div class="watchVideo">
                            <a href="https://www.youtube.com/watch?v=XSGBVzeBUbk" data-lity>
                                <span><i class="fa fa-play" aria-hidden="true"></i></span>
                                <p class="btn-text">Watch Video</p>
                            </a>
                        </div>
-->
                    </div>
                </div>

                <div class="penImg one">
                    <img src="{{asset('img/banner-assets/fusion.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>

            <div class="item">
                <img src="{{asset('img/banner-assets/1.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>liquid ball point pen</h2>
                    <h1>ultron<small>2X</small></h1>
                    <p>For smoothest gliding experiance, you do not just write, you glide. And gives you 2X wrting
                        compared to other ordinary pens.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/products">Explore Now</a>
                        </div>

                        <!--
                        <div class="watchVideo">
                            <a href="https://www.youtube.com/watch?v=XSGBVzeBUbk" data-lity>
                                <span><i class="fa fa-play" aria-hidden="true"></i></span>
                                <p class="btn-text">Watch Video</p>
                            </a>
                        </div>
-->
                    </div>
                </div>

                <div class="penImg two">
                    <img src="{{asset('img/banner-assets/ultron-old.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>

            <div class="item">
                <img src="{{asset('img/banner-assets/6.png')}}" class="img-responsive">
                <div class="container itemContent">
                    <h2>Gel Pen</h2>
                    <h1>Geltron</h1>
                    <p>Best of both the worlds, writing quality of a fountain pen & smooth gliding of ball points, ideal
                        for students who want hight quality & fast writing.</p>

                    <div class="button-groups">
                        <div class="explorenow">
                            <a href="/products">Explore Now</a>
                        </div>

                        <!--
                        <div class="watchVideo">
                            <a href="https://www.youtube.com/watch?v=XSGBVzeBUbk" data-lity>
                                <span><i class="fa fa-play" aria-hidden="true"></i></span>
                                <p class="btn-text">Watch Video</p>
                            </a>
                        </div>
-->
                    </div>
                </div>

                <div class="penImg three">
                    <img src="{{asset('img/banner-assets/geltron.png')}}" alt="">
                </div>

                <div class="bannerMainBg">
                </div>
            </div>
        </div>

        <div class="home-carousel owl-carousel visible-xs">
            <div class="item">
                <a href="/product/liquid-ball-point-pens/ultron-2x">
                    <img src="{{asset('img/home/Mobile-banner2.jpg')}}" class="img-responsive">
                </a>

                <div class="hiddenClickablediv">
                    <a href="/product/liquid-ball-point-pens/ultron-2x"></a>
                </div>
            </div>

            <div class="item">
                <a href="/product/gel-pens/geltron">
                    <img src="{{asset('img/home/Mobile-banner3.jpg')}}" class="img-responsive">
                </a>

                <div class="hiddenClickablediv">
                    <a href="/product/gel-pens/geltron"></a>
                </div>
            </div>

            <div class="item">
                <a href="/product/fountain-pens/icon">
                    <img src="{{asset('img/home/Mobile-banner1.jpg')}}" class="img-responsive">
                </a>

                <div class="hiddenClickablediv">
                    <a href="/product/fountain-pens/icon"></a>
                </div>
            </div>
        </div>

        <a href="#pensBlock" class="scrollMousewapper">
            <img src="{{asset('img/home/mouse-img.png')}}" class="img-responsive" alt="">
            <p>Scroll</p>
        </a>

        <!--
        <div class="path-btm">
            <h3>don't just write, Glide.</h3>
        </div>
-->
    </div>
</div>
<!-- homeBannerWrapper -->

<!-- penblocksWrapper -->
<div id="pensBlock" class="penblocksWrapper">
    <div class="container-fluids">
        <div class="row" style="display:none;">
            <div class="allpenBlocks">
                <div class="bigpenblock redBg" data-aos="zoom-in" data-aos-easing="linear">
                    <div class="text-block">
                        <h2>Ultron Fusion Grip 3X</h2>
                        <p>Futuristic double injected mould design, for the most superior grip and comfortable writing
                            experience. It also writes 3 times longer compared to other ordinary pens.</p>
                        <a href="single-product.php">Read More</a>
                    </div>

                    <div class="img-block">
                        <img src="{{asset('img/home/Ultron-Fusion3x.png')}}" class="img-responsive" alt="">
                    </div>
                </div>

                <div class="smallblockwrapper">
                    <div class="smallblock blackBg" data-aos="fade-up" data-aos-easing="linear">
                        <div class="text-block">
                            <h2>Ultron 2X</h2>
                            <p>For the smoothest gliding experience! You don’t just write, you glide. It gives you a 2X
                                writing compared to other ordinary pens.</p>
                            <a href="single-product.php">Read More</a>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/Ultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                    </div>

                    <div class="smallblock yellowBg" data-aos="fade-up" data-aos-easing="linear">
                        <div class="text-block">
                            <h2>Geltron Gel</h2>
                            <p>Best of both the worlds, writing quality of a fountain pen & smooth writing of ball
                                point. ideal for students who want high quality & fast writing.</p>
                            <a href="single-product.php">Read More</a>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/Geltron-gel.png')}}" class="img-responsive" alt="">
                        </div>
                    </div>

                    <div class="smallblock greenBg" data-aos="fade-up" data-aos-easing="linear">
                        <div class="text-block">
                            <h2>Ultron Softfeel</h2>
                            <p>Double injected mould design, for the most superior grip and comfortable writing
                                experience. And a smooth retractable mechanism.</p>
                            <a href="single-product.php">Read More</a>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/Ultron-softfeel-2.png')}}" class="img-responsive" alt="">
                        </div>
                    </div>

                    <div class="smallblock blueBg" data-aos="fade-up" data-aos-easing="linear">
                        <div class="text-block">
                            <h2>Click</h2>
                            <p>Futuristic triangular design and a smooth writing experience.</p>
                            <a href="single-product.php">Read More</a>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/Ultron-Fusion3x.png')}}" class="img-responsive" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rows">

            <div class="globalHeading">
                <h1>Our Trending Products</h1>
            </div>

            <section class="swiper-container loading">
                <div class="swiper-wrapper">
                    <div class="swiper-slide one">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid
                                ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Ultron Fusion
                                Grip <span class="small">3x</span> </p>
                            <span class="caption" data-swiper-parallax="-20%">Futuristic double injected mould design,
                                for the most superior grip and comfortable writing experience. It also writes 3 times
                                longer compared to other ordinary pens.</span>

                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/ultron-fusion-grip-3x" target="_blank">Explore
                                    Now</a>
                            </div>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/new/sample-2.png')}}" class="img-responsive"
                                alt="Ultorn Fusion Grip 3X" loading="lazy">
                        </div>

                        <div class="bg"></div>
                    </div>
                    <div class="swiper-slide one ultron2XTrend">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid
                                ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Ultron <span
                                    class="small">2x</span></p>
                            <span class="caption" data-swiper-parallax="-20%">For the smoothest gliding experience! You
                                don’t just write, you glide. It gives you a 2X writing compared to other ordinary
                                pens.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/ultron-2x" target="_blank">Explore Now</a>
                            </div>
                        </div>

                        <div class="img-block">
                            <img src="{{asset('img/home/new/Ultron2xTrending.png')}}" class="img-responsive"
                                alt="Ultorn 2X" loading="lazy">
                        </div>
                    </div>
                    <!-- <div class="swiper-slide three">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Ultron softfeel</p>
                            <span class="caption" data-swiper-parallax="-20%">Double injected mould design, for the most superior grip and comfortable writing experience. And a smooth retractable mechanism.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/ultron-softfeel" target="_blank">Explore Now</a>
                            </div>
                        </div>
                        <div class="img-block">
                            <img src="{{asset('img/home/new/Ultron-softfeel-2.png')}}" class="img-responsive" alt="Ultorn softfeel">
                        </div>
                    </div> -->
                    <div class="swiper-slide one tektronTrend">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid
                                ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Tektron</p>
                            <span class="caption" data-swiper-parallax="-20%">Experience effortless writing with our
                                pens’ comfortable grip and stylish translucent body in vibrant colours. Powered by
                                innovative jet ink technology, enjoy smooth and precise writing with each stroke.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/tektron" target="_blank">Explore Now</a>
                            </div>
                        </div>
                        <div class="img-block">
                            <img src="{{asset('img/home/new/TektronTrending.png')}}" class="img-responsive"
                                alt="Ultorn softfeel">
                        </div>
                    </div>
                    <div class="swiper-slide one geltronGelTren">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid
                                ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Geltron Gel</p>
                            <span class="caption" data-swiper-parallax="-20%">Best of both the worlds, writing quality
                                of a fountain pen & smooth writing of ball point. Ideal for students who want high
                                quality & fast writing.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/gel-pens/geltron" target="_blank">Explore Now</a>
                            </div>
                        </div>
                        <div class="img-block">
                            <img src="{{asset('img/home/new/GeltronTrending.png')}}" class="img-responsive"
                                alt="Unomax Geltron Gel" loading="lazy">
                        </div>
                    </div>
                    <!-- <div class="swiper-slide five">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Ultron-Click</p>
                            <span class="caption" data-swiper-parallax="-20%">Futuristic triangular design and a smooth writing experience.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/ultron-click" target="_blank">Explore Now</a>
                            </div>
                        </div>
                        <div class="img-block">
                            <img src="{{asset('img/home/new/Click-2.png')}}" class="img-responsive" alt="Unomax Click" loading="lazy">
                        </div>
                    </div> -->
                    <div class="swiper-slide one xtronTrend">
                        <div class="content">
                            <p class="smallTitle" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">liquid
                                ball point pen</p>
                            <p class="title" data-swiper-parallax="-22%" data-swiper-parallax-scale=".7">Xtron Wood</p>
                            <span class="caption" data-swiper-parallax="-20%">Enjoy smooth writing with our pens’ comfy
                                grip and stylish wooden body. Its advanced jet ink
                                technology ensures precise writing every time. Elevate your writing experience with a
                                pen
                                that combines style, comfort, and innovation perfectly.</span>
                            <div class="readMore" data-swiper-parallax="-20%">
                                <a href="/product/liquid-ball-point-pens/xtron-wood" target="_blank">Explore Now</a>
                            </div>
                        </div>
                        <div class="img-block">
                            <img src="{{asset('img/home/new/XtronWoodTrending.png')}}" class="img-responsive"
                                alt="Unomax Click" loading="lazy">
                        </div>
                    </div>
                </div>

                <!-- If we need pagination -->
                <div class="swiper-pagination"></div>
                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev swiper-button-white"></div>
                <div class="swiper-button-next swiper-button-white"></div>
            </section>
        </div>
    </div>
</div>
<!-- penblocksWrapper -->

<!-- folloUsWrapper -->
<div class="folloUsWrapper" style="display:none;">
    <h1>Follow Us On</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-6 d-flex-desktop nopadding">
                <div class="col-md-4 small-boxes">
                    <div class="followImgBox" data-aos="zoom-in" data-aos-easing="linear">
                        <a href="#">
                            <img src="{{asset('img/home/followOne.png')}}" class="img-responsive" alt="" loading=lazy>
                            <div class="topImg small-img">
                                <img src="{{asset('img/home/instagram.png')}}" alt="">
                            </div>
                        </a>
                    </div>

                    <div class="followImgBox" data-aos="zoom-in" data-aos-easing="linear" data-aos-delay="100">
                        <a href="#">
                            <img src="{{asset('img/home/followOne.png')}}" class="img-responsive" alt="" loading=lazy>
                            <div class="topImg small-img">
                                <img src="{{asset('img/home/instagram.png')}}" alt="">
                            </div>
                        </a>
                    </div>

                    <div class="followImgBox" data-aos="zoom-in" data-aos-easing="linear" data-aos-delay="300">
                        <a href="#">
                            <img src="{{asset('img/home/followOne.png')}}" class="img-responsive" alt="" loading=lazy>
                            <div class="topImg small-img">
                                <img src="{{asset('img/home/instagram.png')}}" alt="">
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-8 big-box">
                    <div class="followImgBox" data-aos="fade-in" data-aos-easing="linear" data-aos-delay="500">
                        <a href="#">
                            <img src="https://placehold.it/500x500" class="img-responsive" alt="" loading=lazy>
                            <div class="topImg">
                                <img src="{{asset('img/home/instagram.png')}}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 big-box">
                <div class="followImgBox" data-aos="fade-in" data-aos-easing="linear" data-aos-delay="700">
                    <a href="#">
                        <img src="{{asset('img/home/followFive.png')}}" class="img-responsive" alt="" loading=lazy>
                        <div class="topImg">
                            <img src="{{asset('img/home/instagram.png')}}" alt="">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- folloUsWrapper -->
@endsection