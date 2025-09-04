@extends('layouts.master')

@section('content')
    <!----start-slider-script---->
    <script src="js/responsiveslides.min.js"></script>
    <script>
        // You can also use "$(window).load(function() {"
        $(function() {
            // Slideshow 4
            $("#slider4").responsiveSlides({
                auto: true,
                pager: true,
                nav: true,
                speed: 500,
                namespace: "callbacks",
                before: function() {
                    $('.events').append("<li>before event fired.</li>");
                },
                after: function() {
                    $('.events').append("<li>after event fired.</li>");
                }
            });

        });
    </script>
    <!----//End-slider-script---->
    <!-- Slideshow 4 -->
    <div id="top" class="callbacks_container">
        <ul class="rslides" id="slider4">
            <li>
                <img src="images/slide1.png" alt="">
                <div class="caption">
                    <div class="slide-text-info">
                        <h1>WILL HELM</h1>
                        <label>WINTER</label>
                        <a class="slide-btn" href="#"><span>99.90$</span> <small>GET NOW</small><label> </label></a>
                    </div>
                </div>
            </li>
            <li>
                <img src="images/slide2.png" alt="">
                <div class="caption">
                    <div class="slide-text-info">
                        <h1>FAST NER2</h1>
                        <label>Dress Shoe</label>
                        <a class="slide-btn" href="#"><span>99.90$</span> <small>GET NOW</small><label> </label></a>
                    </div>
                </div>
            </li>
            <li>
                <img src="images/slide1.png" alt="">
                <div class="caption">
                    <div class="slide-text-info">
                        <h1>WILL HELM</h1>
                        <label>WINTER</label>
                        <a class="slide-btn" href="#"><span>99.90$</span> <small>GET NOW</small><label> </label></a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <div class="clearfix"> </div>
    <!----- //End-slider---->
    <!----content---->
    <div class="content">
        <div class="container">
            <!---top-row--->
            <div class="top-row w-80/100 max-w[1024px] m-auto px-[15px]">
                {{-- <div class="col-xs-4">
                    <div class="top-row-col1 flex flex-col justify-center items-center">
                        <h2>WOMEN</h2>
                        <img class="r-img text-center" src="images/img-w.jpg" title="name" />
                        <span><img src="images/obj1.png" title="name" /></span>
                        <h4>TOTAL</h4>
                        <label>357 PRODUCTS</label>
                        <a class="r-list-w cursor-pointer" href="/products/Women"><img src="images/list-icon.png" title="list" /></a>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="top-row-col1 flex flex-col justify-center items-center">
                        <h2>MEN</h2>
                        <img class="r-img text-center" src="images/man-r-img.jpg" title="name" />
                        <span><img src="images/obj2.png" title="name" /></span>
                        <h4>TOTAL</h4>
                        <label>357 PRODUCTS</label>
                        <a class="r-list-w cursor-pointer" href="/products/Men"><img src="images/list-icon.png" title="list" /></a>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="top-row-col1 flex flex-col justify-center items-center">
                        <h2>KIDS</h2>
                        <img class="r-img text-center" src="images/kid-r-img.jpg" title="name" />
                        <span><img src="images/obj3.png" title="name" /></span>
                        <h4>TOTAL</h4>
                        <label>357 PRODUCTS</label>
                        <a class="r-list-w cursor-pointer" href="/products/Kids"><img src="images/list-icon.png" title="list" /></a>
                    </div>
                </div> --}}
                @foreach($categories as $category)
                    <div class="col-xs-4">
                        <div class="top-row-col1 flex flex-col justify-center items-center">
                            <h2>{{ strtoupper($category->name) }}</h2>
                            <img class="r-img text-center img-responsive" src="{{ $category->image }}" title="name">
                            <span><img src="{{ asset('images/objs' . $loop->iteration . '.png') }}" title="name"></span>
                            <h4>TOTAL</h4>
                            <label>{{ $category->products_count }} PRODUCTS</label>
                            <a class="r-list-w cursor-pointer" href="/categories/{{ $category->name }}"><img src="{{ asset('images/list-icon.png') }}" title="list"></a>
                        </div>
                    </div>
                @endforeach
                <div class="clearfix">
            </div>
        </div>
        <!---top-row--->
        <div class="container w-80/100 max-w[1024px] m-auto px-[15px]" style="width: 80%;">
            <!----speical-products---->
            <div class="special-products" style="margin: 2em 15px 5em;">
                <div class="s-products-head">
                    <div class="s-products-head-left">
                        <h3>LATEST <span>PRODUCTS</span></h3>
                    </div>
                    <div class="s-products-head-right">
                        <a href="/products"><span> </span>view all products</a>
                    </div>
                    <div class="clearfix"> </div>
                </div>
                <!----special-products-grids---->
                <div class="special-products-grids">
                    @foreach ($last_products as $lp)
                        <div class="col-md-3 special-products-grid text-center">
                            <a class="brand-name" href="product"><img src="{{ $lp->brand->image }}" class="m-auto" title="name" /></a>
                            <a class="product-here" href="product/{{ $lp->id }}"><img src="{{ $lp->image }}" title="product-name" style="height: 160px;" /></a>
                            <h4><a href="product/{{ $lp->id }}">{{ $lp->name }}</a></h4>
                            <a class="product-btn" href="product/{{ $lp->id }}"><span>{{ $lp->price }}$</span><small>GET NOW</small><label> </label></a>
                        </div>
                    @endforeach

                    <div class="clearfix"> </div>
                </div>
                <!---//special-products-grids---->
            </div>
            <!---//speical-products---->
        </div>
        <!----content---->
    </div>
    <!----container---->

@endsection
