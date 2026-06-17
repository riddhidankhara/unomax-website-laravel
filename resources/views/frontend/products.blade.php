@extends('layouts.app')
@section('content')
<style>
.productsBoxWrapper {
    padding: 135px 0px 20px;
}

.giftSet img {
    width: 68%;
    margin-top: -20px;
    margin-bottom: 15px;
}

/* .navbar-nav>li .search-boxWrapper {
    display: none;
}

.navbar-nav>li .search-boxWrapper2,
.search-boxWrapper2 {
    visibility: visible;
} */

@media only screen and (max-width: 767px) {
    .productsBoxWrapper {
        padding: 90px 0px 0px 0px;
    }

    .search-boxWrapper {
        display: none;
    }

}


@media only screen and (min-device-width : 768px) and (max-device-width : 1024px) and (orientation : portrait) {
    .productsBoxWrapper {
        padding: 165px 0px 70px;
    }
}

@media(min-width:1600px) {
    .giftSet img {
        width: 45%;
    }
}
</style>
<!-- <div class="global-section">
    <h1>Products</h1>
    <div class="breadcrumb-section">
        <span class="fa fa-home"></span>
        <span><a href="/">Home</a></span>
        <span><i class="fa fa-angle-right"></i></span>
        <span><a href="#">Products</a></span>
    </div>
</div> -->

<!-- productsBoxWrapper -->
<div class="productsBoxWrapper productCategoryPageOuter">
    <div class="container-fluid">
        <div class="rows productsBoxWrappinner productCategoryPage">
            <div class="col-md-6">
                <div class="productsBox blue-bg">
                    <h1>Liquid Ball Point Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/1.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/liquid-ball-point-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox gel-bg">
                    <h1>Gel Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/2.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/gel-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox rollerPens">
                    <h1>Roller Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/Rolltronblue.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/roller-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox fountain-bg">
                    <h1>Fountain Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/4.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/fountain-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox pink-bg">
                    <h1>Metal Ball Point Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/3.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/metal-ball-point-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox MetalrollerPens">
                    <h1>Metal Roller Pens</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/MetalRoller.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/metal-roller-pens">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox mechPencil">
                    <h1>Mechanical Pencils</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/mechPencilListImg.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/mechanical-pencils">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox Highlighters">
                    <h1>Highlighters</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/highlightersListImg.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/highlighters">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox markers">
                    <h1>Markers</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/WhiteMarkerblueNew-3.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/markers">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox gitsetClr">
                    <h1>Gift Set</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/gift-box.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/gift-set">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox metalgitsetClr">
                    <h1>Metal Gift Set</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/metal-gift-set.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/metal-gift-set">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox geoBoxclr">
                    <h1>Geometry Box</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/geometry-box.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/geometry-box">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox crayonsclr">
                    <h1>Wax Crayons</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/wax-crayons.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/wax-crayons">Explore Now</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="productsBox pasetlclr">
                    <h1>Oil Pastels</h1>
                    <div class="productsBoxImg">
                        <img src="{{asset('img/products/oil-pastels.png')}}" class="img-responsive" alt="">
                    </div>
                    <a href="/product/wax-crayons">Explore Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- productsBoxWrapper -->
@endsection