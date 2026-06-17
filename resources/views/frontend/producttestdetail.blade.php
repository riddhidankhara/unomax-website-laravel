@extends('layouts.app')
@section('content')

<style>
    body {
        background: -moz-linear-gradient(357deg, rgba(97, 42, 185, 1) 0%, rgba(138, 67, 221, 1) 80%, rgba(138, 67, 221, 1) 100%);
        /* ff3.6+ */
        background: -webkit-gradient(linear, left top, right top, color-stop(0%, rgba(97, 42, 185, 1)), color-stop(80%, rgba(138, 67, 221, 1)), color-stop(100%, rgba(138, 67, 221, 1)));
        /* safari4+,chrome */
        background: -webkit-linear-gradient(357deg, rgba(97, 42, 185, 1) 0%, rgba(138, 67, 221, 1) 80%, rgba(138, 67, 221, 1) 100%);
        /* safari5.1+,chrome10+ */
        background: -o-linear-gradient(357deg, rgba(97, 42, 185, 1) 0%, rgba(138, 67, 221, 1) 80%, rgba(138, 67, 221, 1) 100%);
        /* opera 11.10+ */
        background: -ms-linear-gradient(357deg, rgba(97, 42, 185, 1) 0%, rgba(138, 67, 221, 1) 80%, rgba(138, 67, 221, 1) 100%);
        /* ie10+ */
        background: linear-gradient(93deg, rgba(97, 42, 185, 1) 0%, rgba(138, 67, 221, 1) 80%, rgba(138, 67, 221, 1) 100%);
        /* w3c */
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#612ab9', endColorstr='#8a43dd', GradientType=1);
        /* ie6-9 */
    }

    .navbar-default {
        background-color: #000;
    }

    .productDetailWrapper .container {
        width: 90%;
    }


    .mainProductSlider {
        margin-top: 20px;
    }

    .mainProductSliderWrapper {
        position: relative;
    }

    .bodyColorSlider {
        position: absolute;
        top: 38%;
        width: 100%;
        left: 4%;
    }

    .bodyColorSlider .slide-container {
        text-align: center;
    }

    .bodyColorSlider .textWrapper {
        display: inline-block;
        padding: 10px 26px;
        border-radius: 18px;
        background-color: transparent;
    }

    .bodyColorSlider .textWrapper h3 {
        margin: 0px;
        font-size: 15px;
        font-weight: 500;
        letter-spacing: 1px;
        color: #fff;
    }

    @media only screen and (max-width: 767px) {

        .productDetailWrapper {
            padding: 50px 0px 50px;
        }

        .productDetailWrapper .row {
            display: block;
        }

        .thumnailImgBox {
            width: 100px;
            height: 100px;
            padding: 10px;
        }

        .mg-left-text {
            margin-left: 0px;
        }

        .productDetailWrapper:before {
            content: "";
            position: absolute;
            width: 370px;
            height: 335px;
            border: 66px solid #C6D4E1;
            border-radius: 50%;
            top: -22%;
            left: -22%;
        }

        .bodyColorSlider {
            margin-top: -10px;
            margin-bottom: 15px;
        }

        .bodyColorSlider .textWrapper h3 {
            margin: 0px;
            font-size: 12px;
        }
    }

    @media only screen and (max-width: 360px) {
        .productDetailWrapper:before {
            top: -23%;
        }
    }

    @media only screen and (max-width: 320px) {
        .productDetailWrapper:before {
            top: -25%;
            left: -30%;
        }
    }

    @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: portrait) {
        .productDetailWrapper:before {
            top: -52%;
            left: -32%;
        }
    }


    @media only screen and (min-width: 1200px) {
        .productDetailWrapper:before {
            top: -75%;
        }
    }

    @media only screen and (min-width: 1366px) {
        .productDetailWrapper:before {
            top: -70%;
        }
    }

    @media only screen and (min-width: 1400px) {
        .productDetailWrapper:before {
            top: -70%;
        }
    }

    @media only screen and (min-width: 1600px) {
        .productDetailWrapper:before {
            top: -115%;
        }
    }

</style>

<!-- productsBoxWrapper -->

<div class="productDetailWrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-8 leftSliderwrapper">
                <div class="mainProductSliderWrapper">
                    <div class="mainProductSlider">
                        <div class="slide-container">
                            <img src="{{asset('img/product-detail/new-img/shadow/blue-capultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                        <div class="slide-container">
                            <img src="{{asset('img/product-detail/new-img/shadow/blue-ultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                        <div class="slide-container">
                            <img src="{{asset('img/product-detail/new-img/shadow/gray-ultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                        <div class="slide-container">
                            <img src="{{asset('img/product-detail/new-img/shadow/red-ultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                        <div class="slide-container">
                            <img src="{{asset('img/product-detail/new-img/shadow/green-ultron2x.png')}}" class="img-responsive" alt="">
                        </div>
                    </div>

                    <div class="bodyColorSlider">
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>Azure Blue</span></h3>
                            </div>
                        </div>
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>Azure Blue</span></h3>
                            </div>
                        </div>
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>Black</span></h3>
                            </div>
                        </div>
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>Red</span></h3>
                            </div>
                        </div>
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>Green</span></h3>
                            </div>
                        </div>

                    </div>

                    <div class="mainProductSliderThumb">
                        <div class="slide-btn">
                            <div class="thumnailImgBox">
                                <img src="{{asset('img/product-detail/new-img/blue-capultron2x-150.png')}}" class="img-responsive" alt="">
                            </div>
                        </div>

                        <div class="slide-btn">
                            <div class="thumnailImgBox">
                                <img src="{{asset('img/product-detail/new-img/blue-ultron2x-150.png')}}" class="img-responsive" alt="">
                            </div>
                        </div>

                        <div class="slide-btn">
                            <div class="thumnailImgBox">
                                <img src="{{asset('img/product-detail/new-img/gray-ultron2x-150.png')}}" class="img-responsive" alt="">
                            </div>
                        </div>
                        <div class="slide-btn">
                            <div class="thumnailImgBox">
                                <img src="{{asset('img/product-detail/new-img/red-ultron2x-150.png')}}" class="img-responsive" alt="">
                            </div>
                        </div>

                        <div class="slide-btn">
                            <div class="thumnailImgBox">
                                <img src="{{asset('img/product-detail/new-img/green-ultron2x-150.png')}}" class="img-responsive" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mg-left-text">
                <div class="productDetailData">
                    <h1>ultron 2X</h1>
                    <h3>liquid ball point pens</h3>
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Totam quasi quia cupiditate numquam, dicta at ut perspiciatis voluptas sint</p>-->
                </div>

                <div class="keyFqturesWrapper">
                    <div class="featuresBox">
                        <h3>Tip Size <span>0.7 mm</span> </h3>

                    </div>

                    <div class="featuresBox">
                        <h3>Ink Colours</h3>
                        <div class="colrsNameWarpper">
                            <div class="colrsName">
                                <p><span class="circle blueCircle"></span>Blue </p>
                            </div>
                            <div class="colrsName">
                                <p><span class="circle blackCircle"></span>Black </p>
                            </div>
                            <div class="colrsName">
                                <p><span class="circle redCircle"></span>Red </p>
                            </div>
                            <div class="colrsName">
                                <p><span class="circle greenCircle"></span>Green </p>
                            </div>
                            <!--
                            <div class="colrsName">
                                <p>All <span class="circle allCircle"></span></p>
                            </div>
-->
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="featuresBox">
                        <h3>Key Features</h3>
                        <ul>
                            <li>Premuim Mat finish body</li>
                            <li>Double Wrting length</li>
                            <li>Jet ink technology</li>
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>

<!-- productsBoxWrapper -->
@endsection
