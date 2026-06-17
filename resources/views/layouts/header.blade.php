<header>
    <!-- Dektop header -->
    <nav class="navbar navbar-default navbar-fixed-top hidden-xs">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="container">
            <div class="navbar-header">
                <button type="button" data-target="#navbarCollapse" data-toggle="collapse" class="navbar-toggle">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <!-- Collection of nav links and other content for toggling -->
            <div id="navbarCollapse" class="collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="pull-left logo"><a href="/"><img src="{{asset('img/logo.png')}}" class="img-responsive"
                                alt="Unomax"></a></li>
                    <div class="main-links">
                        <li class="{{ $tabActive['home'] }} animateLink"><a href="/">Home</a></li>
                        <li class="{{ $tabActive['aboutus'] }} animateLink"><a href="/about-us">About Us</a></li>
                        <li class="dropdown {{ $tabActive['product'] }} animateLink">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="/products"
                                onclick="NewTab()">Products</a>
                            <ul class="dropdown-menu">
                                <li><a href="/product/liquid-ball-point-pens">Liquid Ball Point Pens</a></li>
                                <li><a href="/product/gel-pens">Gel Pens</a></li>
                                <li><a href="/product/roller-pens">Roller Pens</a></li>
                                <li><a href="/product/fountain-pens">Fountain Pens</a></li>
                                <li><a href="/product/metal-ball-point-pens">Metal Ball Point Pens</a></li>
                                <li><a href="/product/metal-roller-pens">Metal Roller Pens</a></li>
                                <li><a href="/product/mechanical-pencils">Mechanical Pencils</a></li>
                                <li><a href="/product/highlighters">Highlighters</a></li>
                                <li><a href="/product/markers">Markers</a></li>
                                <li><a href="/product/gift-set">Gift Set</a></li>
                                <li><a href="/product/metal-gift-set">Metal Gift Set</a></li>
                                <li><a href="/product/geometry-box">Geometry Box</a></li>
                                <li><a href="/product/wax-crayons">Wax Crayons</a></li>
                                <li><a href="/product/oil-pastels">Oil Pastels</a></li>
                                <!-- <li><a href="/product/mathematical-drawing-instument">Mathematical Drawing Instument</a></li> -->
                            </ul>
                        </li>
                        <!--                            <li><a href="/news">In The News</a></li>-->
                        <li class="{{ $tabActive['contact'] }} animateLink"><a href="/contact">Contact</a></li>
                    </div>

                    <!--<li class="pull-right" style="visibility: hidden;"><a href="#loginModal" role="button" data-toggle="modal">Login</a></li>-->

                    <li class="pull-right">
                        <div class="search-boxWrapper">
                            <div class='search-box'>
                                <input class="search-text" type="text" id="searchText" placeholder="Search...">
                                <button href="#" class="search-btn">
                                    <i class="fa fa-search"></i>
                                </button>
                                <div class="filter-count">
                                    <p class="filter-count-text"></p>
                                </div>
                                <p id="no-count2"></p>
                            </div>
                        </div>

                        <div class="search-boxWrapper2">
                            <div class='search-box'>
                                <input class="search-text" type="text" id="searchList" placeholder="Search...">
                                <button href="#" class="search-btn">
                                    <i class="fa fa-search"></i>
                                </button>
                                <div class="filter-count-list hidden" id="filter-list">
                                    <ul>
                                        @php
                                        $products = App\Models\Product::get();
                                        @endphp

                                        @foreach($products as $item)

                                        <li id="filter-product">
                                            <a href="/product/{{@$item->category->slug.'/'.$item->slug}}">
                                                <span class="imgThumb">
                                                    <img src="https://www.unomaxpens.com/public/images/products/Ultron-2x-m.png"
                                                        class="img-responsive" alt="">
                                                </span>
                                                <span class="text product-name-list">
                                                    {{ $item->tag_line }}
                                                </span>
                                            </a>
                                        </li>
                                        @endforeach

                                    </ul>
                                </div>
                                <!--<p id="no-count3"></p>-->
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Dektop header -->

    <!-- Mobile header -->
    <div class="mobile-header-wrapper visible-xs">
        <div class="mobile-header">
            <div id="header-menu-icon" class="header-icon menu-icon">
                <svg viewBox="0 0 24 24" class="hamburger">
                    <path
                        d="M3.444 5.422a.733.733 0 110-1.466h17.047a.733.733 0 110 1.466H3.444zm0 7.111a.733.733 0 110-1.466h17.047a.733.733 0 110 1.466H3.444zm0 7.111a.733.733 0 110-1.466h17.047a.733.733 0 110 1.466H3.444z"
                        fill="#3E4152" fillrule="evenodd"></path>
                </svg>

                <div class="mobile-logo">
                    <a href="/"><img src="{{asset('img/mobile-logo.png')}}" class="img-responsive" alt="Unomax"></a>
                </div>

                <div class="pull-right search-boxWrapper-outer">
                    <div class="search-boxWrapper">
                        <div class='search-box'>
                            <input class="search-text" type="text" id="searchTextMobile" placeholder="Search...">
                            <button href="#" class="search-btn">
                                <i class="fa fa-search"></i>
                            </button>
                            <div class="filter-count">
                                <p class="filter-count-text"></p>
                            </div>
                            <p id="no-count"></p>
                        </div>
                    </div>

                    <div class="search-boxWrapper2">
                        <div class='search-box'>
                            <input class="search-text" type="text" id="searchListMobile" placeholder="Search...">
                            <button href="#" class="search-btn">
                                <i class="fa fa-search"></i>
                            </button>
                            <div class="filter-count-list hidden" id="filter-list-mobile">
                                <ul>
                                    @php
                                    $products = App\Models\Product::get();
                                    @endphp

                                    @foreach($products as $item)
                                    <li id="filter-product-mobile">
                                        <a href="/product/{{@$item->category->slug.'/'.$item->slug}}">
                                            <span class="imgThumb">
                                                <img src="https://www.unomaxpens.com/public/images/products/Ultron-2x-m.png"
                                                    class="img-responsive" alt="">
                                            </span>
                                            <span class="text product-name-list">
                                                {{ $item->tag_line }}
                                            </span>

                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            <!--<p id="no-count3"></p>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Mobile header -->

    <div class="sidebar-menu-wrapper">
        <div class="sidebar-menu">
            <div class="menu-head">
                <img src="{{asset('img/mobile-logo.png')}}" class="img-responsive" alt="Unomax">
            </div>

            <div class="menu-links">
                <div id="navbarCollapse" class="navbar-collapse collapse in" aria-expanded="true" style="">
                    <ul class="nav navbar-nav">
                        <li class="{{ $tabActive['home'] }}"><a href="/" class="navLinks">Home</a></li>
                        <li class="{{ $tabActive['aboutus'] }}"><a href="/about-us" class="navLinks">About Us</a></li>
                        <li class="{{ $tabActive['product'] }}"><a href="/products" class="navLinks">Products</a></li>
                        <li class="dropdown">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="#" aria-expanded="false">Products
                                Category<b class="caret"></b></a>
                            <ul class="dropdown-menu">
                                <!--
                                <li><a href="/product/liquid-ball-point-pens">Liquid Ball Point Pens</a></li>
                                <li><a href="/product/gel-pens">Gel Pens</a></li>
                                <li><a href="/product/metal-ball-point-pens">Metal Ball Point Pens</a></li>
                                <li><a href="/product/metal-roller-pens">Metal Roller Pens</a></li>
                                <li><a href="/product/roller-pens">Roller Pens</a></li>
                                <li><a href="/product/fountain-pens">Fountain Pens</a></li>
                                <li><a href="/product/markers">Markers</a></li>
                                <li><a href="/product/gift-set">Gift Set</a></li>
-->
                                <li><a href="/product/liquid-ball-point-pens">Liquid Ball Point Pens</a></li>
                                <li><a href="/product/gel-pens">Gel Pens</a></li>
                                <li><a href="/product/roller-pens">Roller Pens</a></li>
                                <li><a href="/product/fountain-pens">Fountain Pens</a></li>
                                <li><a href="/product/metal-ball-point-pens">Metal Ball Point Pens</a></li>
                                <li><a href="/product/metal-roller-pens">Metal Roller Pens</a></li>
                                <li><a href="/product/mechanical-pencils">Mechanical Pencils</a></li>
                                <li><a href="/product/highlighters">Highlighters</a></li>
                                <li><a href="/product/markers">Markers</a></li>
                                <li><a href="/product/gift-set">Gift Set</a></li>
                                <li><a href="/product/metal-gift-set">Metal Gift Set</a></li>
                                <li><a href="/product/geometry-box">Geometry Box</a></li>
                                <li><a href="/product/wax-crayons">Wax Crayons</a></li>
                                <li><a href="/product/oil-pastels">Oil Pastels</a></li>
                                 <li><a href="/product/mathematical-drawing-instument">Mathematical Drawing Instument</a></li>
                            </ul>
                        </li>
                        <li class="{{ $tabActive['contact'] }}"><a href="/contact">Contact</a></li>
                    </ul>

                </div>


            </div>
        </div>

        <div class="closeMenu">
            <p><i class="fa fa-times" aria-hidden="true"></i></p>
        </div>
    </div>
</header>