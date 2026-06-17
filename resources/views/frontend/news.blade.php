@extends('layouts.app')
@section('content')

<div class="global-section">
    <h1>In The News</h1>
    <div class="breadcrumb-section">
        <span class="fa fa-home"></span>
        <span><a href="/">Home</a></span>
        <span><i class="fa fa-angle-right"></i></span>
        <span><a href="#">In The News</a></span>
    </div>
</div>

<!-- newsWrapper -->
<div class="newsWrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="news-section">
                    <div class="col-md-4">
                        <div class="newsBox">
                            <img src="{{asset('img/news/news-1.png')}}" class="img-responsive" alt="">
                            <div class="content">
                                <h4>Lorem Ipsum Simply Dummy</h4>
                                <p class="readmore">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Odit sit mollitia dignissimos, perferendis quas dolor...</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="newsBox">
                            <img src="{{asset('img/news/news-2.png')}}" class="img-responsive" alt="">
                            <div class="content">
                                <h4>Lorem Ipsum Simply Dummy</h4>
                                <p class="readmore">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Odit sit mollitia dignissimos, perferendis quas dolor...</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="newsBox">
                            <img src="{{asset('img/news/news-3.png')}}" class="img-responsive" alt="">
                            <div class="content">
                                <h4>Lorem Ipsum Simply Dummy</h4>
                                <p class="readmore">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Odit sit mollitia dignissimos, perferendis quas dolor...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- newsWrapper -->

@endsection
