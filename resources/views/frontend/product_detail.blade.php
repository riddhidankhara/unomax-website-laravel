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

.activeThumb {
    border: 1px solid #E31E25;
}

.navbar-default {
    background-color: #000;
}

.productDetailWrapper .container {
    width: 90%;
}


/*
    .productDetailWrapper:before {
    display: none;
    }

    .angle {
    position: absolute;
    width: 1000px;
    height: 1000px;
    border: 169px solid #C6D4E1;
    border-radius: 50%;
    top: -95%;
    left: -9%;
    }
*/

@media only screen and (max-width: 767px) {

    .productDetailWrapper {
        padding: 50px 0px 50px;
    }

    .productDetailWrapper .row {
        display: block;
    }

    /*
        .thumnailImgBox {
        width: 100px;
        height: 100px;
        padding: 10px;
        }
*/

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
        top: -24%;
        left: -22%;
    }


}
</style>
<!-- productsBoxWrapper -->

<div
    class="productDetailWrapper @if(Request::is('product/mechanical-pencils/*')){{'mechanicalPencilDetail'}}@endif @if(Request::is('product/liquid-ball-point-pens/ultron-fashion')){{'ultronFashion'}}@endif @if(Request::is('product/markers/permanent-marker')){{'jumboDetail'}}@endif @if(Request::is('product/markers/white-board-marker')){{'jumboDetail'}}@endif @if(Request::is('product/markers/white-board-marker')){{'jumboDetail'}}@endif @if(Request::is('product/wax-crayons/*')){{'wax-crayon-detail'}}@endif @if(Request::is('product/geometry-box/mathematical-drawing-instruments')){{'mathInstrument'}}@endif @if(Request::is('product/mathematical-drawing-instument/cosmos')){{'mathInstrument'}}@endif @if(Request::is('product/oil-pastels/*')){{'oil-pastels-detail'}}@endif @if(Request::is('product/liquid-ball-point-pens/4-tron')){{'fourTronDetail'}}@endif @if(Request::is('product/liquid-ball-point-pens/digitron')){{'digitronDetail'}}@endif @if(Request::is('product/markers/correct-o-pen-mini')){{'correctMiniDetail'}}@endif @if(Request::is('product/geometry-box/*')){{'geometry-boxDetail'}}@endif">
    <div class="angle"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-8 leftSliderwrapper">
                <div class="mainProductSliderWrapper">
                    <div class="mainProductSlider">
                        @if(isset($productimage) && count($productimage)>0)
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Blue")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Black")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Red")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Green")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Gold")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Silver")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Brown")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Light Green")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Turquoise Blue")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Orange")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Violet")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Pink")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Gray")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="White")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Yellow")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Assorted")
                        <div class="slide-container">
                            <a href="#productGalleryPop" role="button" data-toggle="modal">
                                <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt=""
                                    data-origin="{{ asset($item->product_color_image)}}">
                            </a>
                        </div>
                        @endif
                        @endforeach
                        @endif

                    </div>

                    <div class="bodyColorSlider">
                        @foreach($productimage as $key => $item)
                        <div class="slide-container">
                            <div class="textWrapper">
                                <h3><span>{{ $item->caption }}</span></h3>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mainProductSliderThumbWrapper">
                        <div class="mainProductSliderThumb slider">
                            @if(isset($productimage) && count($productimage)>0)
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Blue")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach

                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Black")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Red")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Green")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Gold")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Silver")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Brown")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Light Green")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Turquoise Blue")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Orange")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Violet")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Pink")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Gray")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="White")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Yellow")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Assorted")
                            <div class="slide-btn">
                                <div class="thumnailImgBox">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </div>
                            </div>
                            @endif
                            @endforeach

                            @endif


                        </div>
                        <div class="slick-arrow-custom next-a">
                            <button class="next-arrow-slick"><i class="fa fa-angle-right"></i></button>
                        </div>
                        <div class="slick-arrow-custom prev-a">
                            <button class="prev-arrow-slick"><i class="fa fa-angle-left"></i></button>
                        </div>
                    </div>


                </div>
            </div>
            <div class="col-md-4 mg-left-text @if(Request::is('product/markers/correct-o-pen')){{'hideColor'}}@endif">
                <div class="productDetailData">
                    <h1>{{ $product[0]->name }} <span class="jumbo">(Jumbo)</span> </h1>
                    <h3>{{ $product[0]->category_name }}</h3>
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Totam quasi quia cupiditate numquam, dicta at ut perspiciatis voluptas sint</p>-->
                </div>

                <div class="keyFqturesWrapper">

                    @if(isset($product[0]->tip_size) & $product[0]->tip_size !="")
                    <div class="featuresBox tipSize">
                        <h3><span class="tip">Tip Size</span> <span class="lead">Lead Size</span>
                            <span>{{ $product[0]->tip_size }}</span> <span class="mm">mm</span>
                        </h3>

                    </div>
                    @endif

                    <div class="featuresBox units">
                        <h3>Per Pack - <span>20 Units</span></h3>

                    </div>

                    <div class="featuresBox inkColor">
                        <h3>Ink Colours</h3>
                        <div class="colrsNameWarpper">
                            @if(isset($colorName) && count($colorName)>0)
                            @foreach($colorName as $key => $item)
                            <div class="colrsName">
                                <p><span class="circle {{ strtolower(trim($item)) }}Circle"></span>
                                    {{ strtolower(trim($item)) }} </p>
                            </div>
                            @endforeach
                            @endif
                            <div class="colrsName fourTronGreen">
                                <p><span class="circle greenCircle"></span> Green</p>
                            </div>
                            <div class="colrsName digitronRed">
                                <p><span class="circle redCircle"></span> Red</p>
                            </div>

                            <!--
							<div class="inksColor @if(Request::is('product/markers/white-board-marker-ink')){{'d-block'}}@endif @if(Request::is('product/markers/permanent-marker-ink')){{'d-block'}}@endif">
								<div class="colrsName">
									<p><span class="circle blueCircle"></span> blue </p>
								</div>
								<div class="colrsName">
									<p><span class="circle blackCircle"></span> black </p>
								</div>
								<div class="colrsName">
									<p><span class="circle redCircle"></span> red </p>
								</div>
								<div class="colrsName">
									<p><span class="circle greenCircle"></span> green </p>
								</div>
							</div>
-->
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="featuresBox keyDetailWrapper">
                        <h3>Key Features</h3>
                        <ul>
                            {!! $product[0]->key_features !!}
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>


<div id="productGalleryPop" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

            <div class="row modal-body">
                <div class="col-md-9">
                    <div class="wrap-modal-slider">
                        <div class="sliderModal">
                            @if(isset($productimage) && count($productimage)>0)
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Blue")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery1">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Black")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery2">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Red")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery3">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Green")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery4">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="White")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery4">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @foreach($productimage as $key => $item)
                            @if($item->color_name=="Assorted")
                            <div class="modalSlideImages zoom">
                                <a href="{{ asset($item->product_color_image)}}" data-fancybox="gallery5">
                                    <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                                </a>
                            </div>
                            @endif
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="productName">
                        <!--
                        <h1>Ultron 2X</h1>
                        <h4>Liquid Ball Point Pens</h4>
-->
                        <h1>{{ $product[0]->name }}</h1>
                        <h4>{{ $product[0]->category_name }}</h4>
                    </div>

                    <div class="keyProdct">
                        <h3>Key Features</h3>
                        <ul>
                            <!--
                            <li>Premuim Mat finish body</li>
                            <li>Double Wrting length</li>
                            <li>Jet ink technology</li>
-->
                            {!! $product[0]->key_features !!}
                        </ul>
                    </div>

                    <div class="row sliderThumnailModal">
                        @if(isset($productimage) && count($productimage)>0)
                        @php $m=0 @endphp
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Blue")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox activeThumb">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Black")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>

                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Red")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Green")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="White")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>
                        @endif
                        @endforeach
                        @foreach($productimage as $key => $item)
                        @if($item->color_name=="Assorted")

                        <a href="#" data-slide="{{ $m++ }}" class="col-md-4 slideThumbModalBox">
                            <img src="{{ asset($item->product_color_image)}}" class="img-responsive" alt="">
                        </a>
                        @endif
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- productsBoxWrapper -->










@endsection