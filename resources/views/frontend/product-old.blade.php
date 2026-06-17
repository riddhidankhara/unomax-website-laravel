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

/*
    .productsBoxWrappinner .col-md-4:nth-child(4),
    .productsBoxWrappinner .col-md-4:nth-child(7) {
    content: "";
    clear: both;
    display: table;
    }
*/

.navbar-nav>li .search-boxWrapper2 {
    display: none;
}

.navbar-nav>li .search-boxWrapper,
.search-boxWrapper {
    visibility: visible
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.footerWrapper {
    margin-top: auto;
}

@media(max-width:767px) {
    .productsBoxWrapper {
        padding: 80px 0px 80px 0px;
    }

    .search-boxWrapper2 {
        display: none;
    }
}

@media(max-width:767px) {
    .productsBoxWrapper {
        padding: 80px 0px 80px 0px;
    }
}
</style>
<!-- productsBoxWrapper -->
<div class="productsBoxWrapper 
   @if(Request::is('product/highlighters')){{'highlightersList'}}@endif 
   @if(Request::is('product/metal-gift-set')){{'metalgiftset'}}@endif 
   @if(Request::is('product/mechanical-pencils')){{'mechanicalPencilsList'}}@endif 
   @if(Request::is('product/gel-pens')){{'gelPensList'}}@endif 
   @if(Request::is('product/gel-pens')){{'metalPensList'}}@endif 
   @if(Request::is('product/markers')){{'markrsPens'}}@endif 
   @if(Request::is('product/gel-pens', 'product/gift-set')){{'newRequirement'}}@endif 
   @if(Request::is('product/metal-ball-point-pens')){{'metalPensList'}}@endif 
   @if(Request::is('product/liquid-ball-point-pens')){{'liquidPensList'}}@endif
   @if(Request::is('product/geometry-box')){{'mathematical'}}@endif
   @if(Request::is('product/mathematical-drawing-instument')){{'mathematical'}}@endif
   @if(Request::is('product/wax-crayons')){{'waxCrayons'}}@endif
   @if(Request::is('product/roller-pens')){{'roller-pens'}}@endif
   @if(Request::is('product/oil-pastels')){{'oil-pastels'}}@endif">
    <!--
    <div class="productSvgBg">
        <img src="img/banner-assets/BG_02.png" class="img-responsive" alt="">
    </div>
-->
    <div class="container">
        <div class="row productsBoxWrappinner ">
            @foreach($product as $key => $item)
            <div class="col-md-4 col-sm-6 mg-btm filterData">
                <div class="block-categories__slider-miniatures-item">
                    <article
                        class="category-miniature @if(Request::is('product/gift-set')){{'newClass'}}@endif @if(Request::is('product/highlighters')){{'newClass'}}@endif @if(Request::is('product/metal-gift-set')){{'newClass'}}@endif">
                        <div class="category-miniature__link block cursor-pointer outline-none">


                            <div class="category-miniature__illustration">
                                <img src="{{asset('img/products/new-img/circle-old.png')}}" class="img-responsive" alt="">
                            </div>

                            <img src="{{asset($item->front_image)}}"
                                class="category-miniature__img pointer-events-none">
                            <div
                                class="category-miniature__title || absolute inset-0 flex items-center justify-center pointer-events-none">

                                <span class="category-miniature__name type-h2">
                                    <div class="highlighterYellow">
                                        <span class="filterName">{{ $item->tag_line }}</span>
                                        <span>HIGHLIGHTER</span>
                                        <span>MECHTRON</span>
                                        <span class="meechNeo">MECHTRON NEO</span>
                                        <span class="twShadeS">(12 SHADES)</span>
                                        <!-- <span class="twPlusShadeS">(12 + 1 SHADES)</span> -->
                                        <!-- <span class="sxPlusShadeS">(16 SHADES)</span> -->
                                    </div>
                                    <span class="newText">(Jumbo)</span>
                                    <span class="mini">(Mini)</span>
                                    <span class="assorted">(Yellow)</span>
                                    <span class="yellow">(Assorted)</span>
                                    <span class="glow">(Glow)</span>
                                    <span class="fivemm">(0.5 mm)</span>
                                    <span class="sevenmm">(0.7 mm)</span>
                                    <span class="ninemm">(0.9 mm)</span>
                                </span>


                                <p class="productDeatilBtn"><a
                                        href="/product/{{ $item->category_slug.'/'.$item->slug}}">Product Detail</a></p>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- productsBoxWrapper -->
@endsection