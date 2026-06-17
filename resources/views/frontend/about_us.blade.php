@extends('layouts.app')
@section('content')

<!-- <div class="global-section">
    <h1>About Us</h1>
    <div class="breadcrumb-section">
        <span class="fa fa-home"></span>
        <span><a href="/">Home</a></span>
        <span><i class="fa fa-angle-right"></i></span>
        <span><a href="#">About Us</a></span>
    </div>
</div> -->
<!-- aboutDataWrapper -->
<div class="aboutDataWrapper">
    <div class="container-fluid">
        <div class="row flex">
            <div class="col-md-6 nopadding" data-aos="fade-right" data-aos-easing="linear" data-aos-delay="500">
                <div class="img">
                    <img src="{{asset('img/about/1.png')}}" class="img-responsive visible-xs" alt="">
                </div>
            </div>
            <div class="col-md-6 nopadding about-data-inner" data-aos="fade-left" data-aos-easing="linear" data-aos-delay="500">
                <div class="about-data">
                    <h1>Redefining the essence of writing...</h1>
                    <p>Unomax is derived from the Latin word &#39;numero uno&#39;, which means number one.
It is led by a team of professionals with one of the best credentials in the writing
instruments industry. We have launched a range of innovative products,
manufactured with state-of-the-art technology to give you the smoothest
writing experience in its class.</p>

                    <p>Unomax product range comes with a unique indigenously developed <strong>"JET INK TECHNOLOGY"</strong>, a special ink formulation for low pressure, easy flow &amp; smooth
writing to give its writing connoisseurs an ultimate essence of seamless and
extraordinary writing never experienced before.</p>

                    <p>Unomax range of products is ergonomically styled, with a special cushion grip
and soft rubberized barrel, for ultimate functionality and comfort. So, whether
you are writing a novel, or sketching a landscape or signing a deal, its free-
flowing ink gives you the pleasure of long, smooth hours of easy writing..</p>

                    <p>UNOMAX in every essence is created to match the needs of Gen-Y in India and
World over. A revolution in writing that will make you shout out loud, <strong style="font-style: italic;">Don’t just Write. Glide.</strong>
                    </p>
                </div>
            </div>
        </div>

        <div class="row flex">
            <div class="col-md-6 col-md-push-6 nopadding" data-aos="fade-left" data-aos-easing="linear" data-aos-delay="500">
                <div class="img two">
                    <img src="{{asset('img/about/2.jpg')}}" class="img-responsive visible-xs" alt="">
                </div>
            </div>
            <div class="col-md-6 col-md-pull-6 nopadding about-data-inner" data-aos="fade-right" data-aos-easing="linear" data-aos-delay="500">
                <div class="about-data">
                    <h1>Our manufacturing</h1>
                    <p>We have one of the largest manufacturing plants in India spread over 2,70,000 sq.
feet manufacturing facility. The plant is equipped with world class state-of-the-art
technology. It comprises of 82 Injection moulding machines, in house tool
maintenance facility and 12 auto assembly machines. All the key manufacturing
processes: foiling, refilling, printing and stamping are automated for fast and
utmost precision manufacturing.</p>

                    <p>At each stage, we have the highest quality control standards in terms of processes
&amp; manufacturing norms. We have one of the most qualified team with years of
technical and professional expertise to deliver high quality products.</p>

                    <p>Unomax is ISO 9001 - 2015 certified and compliant with international manufacturing
norms for companies like Walmart, Kmart & Zebra.</p>
                    <!--- At Unomax we ensure highest standard of safety and provide all facilities for employee comfort, a canteen, creche, first aid and more. -->
                </div>
            </div>

        </div>
    </div>
</div>
<!-- aboutDataWrapper -->

<!-- teamWrapper -->
<div class="teamWrapper" style="display:none;">
    <div class="container">
        <div class="main-heading" data-aos="fade-up" data-aos-easing="linear">
            <h1>Our Team</h1>
        </div>

        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="teamSlider owl-carousel">
                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="content-block">
                            <img src="{{asset('img/about/team/1.png')}}" class="img-responsive" alt="">
                            <div class="overlay-content">
                                <h4>Lorem Ipusm </h4>
                                <p>Lorem Ipsum</p>
                                <ul>
                                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                                    <li><a href=""><i class="fa fa-linkedin"></i></a></li>
                                    <li><a href=""><i class="fa fa-twitter"></i></a></li>
                                    <li><a href=""><i class="fa fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- teamWrapper -->
@endsection
