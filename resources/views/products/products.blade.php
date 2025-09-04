@extends('layouts.master')

@section('content')
    <!----content---->
    <div class="content w-80/100 m-auto">
        <div class="container">
            <!--- products ---->
            <div class="products">
                <div class="product-filter">
                    <h1><a href="#">FILTER</a></h1>
                    <div class="product-filter-grids">
                        <div class="col-md-3 product-filter-grid1-brands">
                            <h3>BRANDS</h3>
                            <ul class="col-md-6 unstyled-list b-list1">
                                <li><a href="#">adidas</a></li>
                                <li><a href="#">nike</a></li>
                                <li><a href="#">camper</a></li>
                                <li><a href="#">superga</a></li>
                                <li><a href="#">timberland</a></li>
                                <li><a href="#">new balance</a></li>
                                <li><a href="#">converse</a></li>
                                <li><a href="#">puma</a></li>
                                <li><a href="#">kinetix</a></li>
                                <div class="clearfix"> </div>
                            </ul>
                            <ul class="col-md-6 unstyled-list b-list2">
                                <li><a href="#">tiger</a></li>
                                <li><a href="#">lacoste</a></li>
                                <li><a href="#">eebok</a></li>
                                <li><a href="#">cat</a></li>
                                <li><a href="#">dockers</a></li>
                                <div class="clearfix"> </div>
                            </ul>
                            <div class="clearfix"> </div>
                        </div>
                        <!---->
                        <div class="col-md-6 product-filter-grid1-brands-col2">
                            <div class="producst-cate-grids">
                                {{-- <div class="col-md-4 producst-cate-grid text-center">
                                    <h2>WOMEN</h2>
                                    <img class="r-img text-center img-responsive" src="images/img-w.jpg" title="name">
                                    <span><img src="images/objs1.png" title="name"></span>
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/Women"><img src="images/list-icon.png" title="list"></a>
                                </div>
                                <div class="col-md-4 producst-cate-grid text-center">
                                    <h2>MEN</h2>
                                    <img class="r-img text-center img-responsive" src="images/man-r-img.jpg" title="name">
                                    <span><img src="images/objs2.png" title="name"></span>
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/Men"><img src="images/list-icon.png" title="list"></a>
                                </div>
                                <div class="col-md-4 producst-cate-grid text-center">
                                    <h2>KIDS</h2>
                                    <img class="r-img text-center img-responsive" src="images/kid-r-img.jpg" title="name">
                                    <span><img src="images/objs3.png" title="name"></span>
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/Kids"><img src="images/list-icon.png" title="list"></a>
                                </div> --}}
                                @foreach($categories as $category)
                                    <div class="col-md-4 producst-cate-grid flex flex-col justify-center items-center">
                                        <h2>{{ strtoupper($category->name) }}</h2>
                                        <img class="r-img text-center img-responsive" src="{{ $category->image }}" title="name">
                                        <span><img src="{{ asset('images/objs' . $loop->iteration . '.png') }}" title="name"></span>
                                        <h4>TOTAL</h4>
                                        <label>{{ $category->products_count }} PRODUCTS</label>
                                        <a class="r-list-w w-fit m-auto block" href="/categories/{{ $category->name }}"><img src="{{ asset('images/list-icon.png') }}" title="list"></a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <!---->
                        <div class="product-filter-grid1-brands-col3">
                            <div class="products-colors">
                                <h3>SELECT COLOR </h3>
                                <li><a href="#"><span class="color1"> </span></a></li>
                                <li><a href="#"><span class="color2"> </span></a></li>
                                <li><a href="#"><span class="color3"> </span></a></li>
                                <li><a href="#"><span class="color4"> </span></a></li>
                                <li><a href="#"><span class="color5"> </span></a></li>
                                <li><a href="#"><span class="color6"> </span></a></li>
                                <li><a href="#"><span class="color7"> </span></a></li>
                                <li><a href="#"><span class="color8"> </span></a></li>
                                <li><a href="#"><span class="color9"> </span></a></li>
                                <li><a href="#"><span class="color10"> </span></a></li>
                                <li><a href="#"><span class="color11"> </span></a></li>
                                <li><a href="#"><span class="color12"> </span></a></li>
                                <li><a href="#"><span class="color13"> </span></a></li>
                                <li><a href="#"><span class="color14"> </span></a></li>
                                <li><a href="#"><span class="color15"> </span></a></li>
                                <li><a href="#"><span class="color16"> </span></a></li>
                                <li><a href="#"><span class="color17"> </span></a></li>
                                <li><a href="#"><span class="color18"> </span></a></li>
                                <li><a href="#"><span class="color19"> </span></a></li>
                                <li><a href="#"><span class="color20"> </span></a></li>
                                <div class="clearfix"> </div>
                            </div>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"> </div>
            <!-- //products ---->
            <!----speical-products---->
            <div class="special-products all-poroducts">
                <div class="s-products-head">
                    <div class="s-products-head-left">
                        <h3>ALL <span>PRODUCTS</span></h3>
                    </div>
                    <div class="clearfix"> </div>
                </div>
                <!----special-products-grids---->
                <div class="special-products-grids">
                    @foreach ($products as $product)
                        <div class="col-md-3 special-products-grid text-center">
                            <a class="brand-name" href="single-page.html">
                                <img src="{{ $product->brand->image }}" class="m-auto" title="name" />
                            </a>
                            <a class="product-here" href="product/{{ $product->id }}">
                                <img src="{{ $product->image }}" title="product-name" />
                            </a>
                            <h4>
                                <a href="product/{{ $product->id }}">{{ $product->name }}</a>
                            </h4>
                            <a class="product-btn" href="product/{{ $product->id }}">
                                <span>{{ $product->price }}$</span>
                                <small>GET NOW</small>
                                <label> </label>
                            </a>
                        </div>
                    @endforeach
                    <div class="clearfix"> </div>
                </div>
                <div class="pagination">{{ $products->links() }}</div>
                <!---//special-products-grids---->
            </div>
            <!----->
        </div>
        <!----content---->
    </div>
    <!----container---->
@endsection
