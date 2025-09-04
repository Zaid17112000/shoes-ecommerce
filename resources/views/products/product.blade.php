@extends('layouts.master')

@section('content')
    @if (request()->session()->has('error'))
        <p class="bg-[#F8D7DA] text-[#58151C] py-5 px-5 max-w-[78%] rounded-2xl" style="margin-inline: auto; margin-block: 20px;">{{ session('error') }}</p>
    @endif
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
                                {{-- <div class="col-md-4 producst-cate-grid flex flex-col justify-center items-center text-center">
                                    <h2>WOMEN</h2>
                                    <img class="r-img text-center img-responsive" src="{{ asset('images/img-w.jpg') }}" title="name">
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/Women"><img src="{{ asset('images/list-icon.png') }}" title="list"></a>
                                </div>
                                <div class="col-md-4 producst-cate-grid flex flex-col justify-center items-center">
                                    <h2>MEN</h2>
                                    <img class="r-img text-center img-responsive" src="{{ asset('images/man-r-img.jpg') }}" title="name">
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/Men"><img src="{{ asset('images/list-icon.png') }}" title="list"></a>
                                </div>
                                <div class="col-md-4 producst-cate-grid flex flex-col justify-center items-center">
                                    <h2>KIDS</h2>
                                    <img class="r-img text-center img-responsive" src="{{ asset('images/kid-r-img.jpg') }}" title="name">
                                    <h4>TOTAL</h4>
                                    <label>357 PRODUCTS</label>
                                    <a class="r-list-w w-fit m-auto block" href="/products/kids"><img src="{{ asset('images/list-icon.png') }}" title="list"></a>
                                </div> --}}
                                @foreach($categories as $category)
                                    <div class="col-md-4 producst-cate-grid flex flex-col justify-center items-center">
                                        <h2>{{ strtoupper($category->name) }}</h2>
                                        <img class="r-img text-center img-responsive" src="{{ $category->image }}" title="name">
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
        </div>
        <div class="clearfix"> </div>
        <!-- //products ---->
        <!----product-details--->
        <div class="product-details">
            <div class="container">
                <div class="product-details-row1">
                    <div class="product-details-row1-head">
                        <h2>{{ $product->category->name }}'sFootwear</h2>
                        <p>{{ $product->name }}</p>
                    </div>
                    <div class="col-md-4 product-details-row1-col1">
                        <!----details-product-slider--->
                        <!-- Include the Etalage files -->
                        <link rel="stylesheet" href="{{ asset('css/etalage.css') }}">
                        <script src="{{ asset('js/jquery.etalage.min.js') }}"></script>
                        <!-- Include the Etalage files -->
                        <script>
                            jQuery(document).ready(function($) {

                                $('#etalage').etalage({
                                    thumb_image_width: 300,
                                    thumb_image_height: 400,
                                    source_image_width: 900,
                                    source_image_height: 1000,
                                    show_hint: true,
                                    click_callback: function(image_anchor, instance_id) {
                                        alert('Callback example:\nYou clicked on an image with the anchor: "' +
                                            image_anchor + '"\n(in Etalage instance: "' + instance_id + '")');
                                    }
                                });
                                // This is for the dropdown list example:
                                $('.dropdownlist').change(function() {
                                    etalage_show($(this).find('option:selected').attr('class'));
                                });

                            });
                        </script>
                        <!----//details-product-slider--->
                        <div class="details-left">
                            <div class="details-left-slider">
                                <ul id="etalage">
                                    <li>
                                        <a href="optionallink.html">
                                            <img class="etalage_thumb_image"
                                                src="{{ asset('images/product-slide/image1_thumb.jpg') }}" />
                                            <img class="etalage_source_image"
                                                src="{{ asset('images/product-slide/image1_large.jpg') }}" />
                                        </a>
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image2_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image2_large.jpg') }}" />
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image3_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image3_large.jpg') }}" />
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image4_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image4_large.jpg') }}" />
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image5_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image5_large.jpg') }}" />
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image6_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image6_large.jpg') }}" />
                                    </li>
                                    <li>
                                        <img class="etalage_thumb_image"
                                            src="{{ asset('images/product-slide/image7_thumb.jpg') }}" />
                                        <img class="etalage_source_image"
                                            src="{{ asset('images/product-slide/image7_large.jpg') }}" />
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 product-details-row1-col2">
                        <div class="product-rating">
                            <a class="rate" href="#"><span> </span></a>
                            <label><a href="#">Read <b>8</b> Reviews</a></label>
                        </div>
                        <div class="product-price">
                            <div class="product-price-left text-right">
                                <span>174.00</span>
                                <h5>{{ $product->price }}$</h5>
                            </div>
                            <div class="product-price-right">
                                <a href="#"><span> </span></a>
                                <label> save <b>40%</b></label>
                            </div>
                            <div class="clearfix"> </div>
                        </div>
                        <div class="product-price-details">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime doloribus, earum, veniam
                                laborum quae, suscipit vitae nostrum est asperiores maiores sit doloremque repellat
                                recusandae pariatur voluptas facere velit quidem tenetur minus itaque explicabo? Numquam
                                nobis omnis provident corporis vero amet soluta, iusto eum exercitationem explicabo
                                officiis, suscipit dolorum incidunt voluptas.</p>
                            <a class="shipping" href="#"><span> </span>Free shipping</a>
                            <div class="clearfix"> </div>
                            <div class="product-size-qty">
                                <div class="pro-size">
                                    <span>Size:</span>
                                    <select name="size" id="sizeSelect">
                                        @foreach ($product->sizes as $size)
                                            <option>{{ $size }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="pro_qty" class="pro-qty">
                                    <span>Qty:</span>
                                    <div class="flex space-x-2">
                                        <div id="minus" class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                            -
                                        </div>
                                        <span id="qty">0</span>
                                        <div id="plus" class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                            +
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"> </div>
                            </div>
                            <div class="clearfix"> </div>
                            <div class="product-cart-share">
                                <div id="add_cart_btn">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $product->id }}">
                                        <input type="hidden" name="name" value="{{ $product->name }}">
                                        <input type="hidden" name="price" value="{{ $product->price }}">
                                        <input type="hidden" id="inputQty" name="quantity" value="0">
                                        <input type="hidden" id="inputSize" name="size" value="">
                                        <button class="add-cart-btn">Add to cart</button>
                                    </form>
                                </div>
                                <ul class="product-share text-right">
                                    <h3>Share This:</h3>
                                    <ul>
                                        <li><a class="share-face" href="#"><span> </span> </a></li>
                                        <li><a class="share-twitter" href="#"><span> </span> </a></li>
                                        <li><a class="share-google" href="#"><span> </span> </a></li>
                                        <li><a class="share-rss" href="#"><span> </span> </a></li>
                                        <div class="clear"> </div>
                                    </ul>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"> </div>
                    <!--//product-details--->
                </div>
                <!---- product-details ---->
                <div class="product-tabs">
                    <!--Horizontal Tab-->
                    <div id="horizontalTab">
                        <ul>
                            <li><a href="#tab-1">Product overwiev</a></li>
                            <li><a href="#tab-2">Features</a></li>
                            <li><a href="#tab-3">Customer reviews</a></li>
                        </ul>
                        <div id="tab-1" class="product-complete-info">
                            <h3>DESCRIPTION:</h3>
                            <p>With its beautiful premium leather, lace-up oxford styling, recycled rubber outsoles and
                                9-inch height, this Earthkeepers City Premium style is an undeniably handsome boot. To
                                complement its rustic, commanding outer appearance, we've paid attention to the inside
                                as well - by adding SmartWool® faux shearling to the linings and crafting the footbed
                                using our exclusive anti-fatigue comfort foam technology to absorb shock. Imported.</p>
                            <span>DETAILS:</span>
                            <div class="product-fea">
                                <p>Premium burnished full-grain leather and suede upper</p>
                                <p>Leather is from a tannery rated Silver for its water, energy and waste-management
                                    practices</p>
                                <p>Leather lining and footbed for a premium feel and optimal comfort</p>
                                <p>SmartWool® faux shearling lining is made with 60% merino wool and 40% PET</p>
                                <p>Reflective insole board for additional warmth under foot</p>
                                <p>100% organic cotton laces</p>
                                <p>SmartWool® fabric-lined anti-fatigue footbed provides superior, all-day comfort and
                                    climate control</p>
                                <p>Timberland® exclusive Gripstick™ and Green Rubber™ outsole is made with 42% recycled
                                    rubber</p>
                            </div>
                        </div>
                        <div id="tab-2" class="product-complete-info">
                            <h3>DESCRIPTION:</h3>
                            <p>With its beautiful premium leather, lace-up oxford styling, recycled rubber outsoles and
                                9-inch height, this Earthkeepers City Premium style is an undeniably handsome boot. To
                                complement its rustic, commanding outer appearance, we've paid attention to the inside
                                as well - by adding SmartWool® faux shearling to the linings and crafting the footbed
                                using our exclusive anti-fatigue comfort foam technology to absorb shock. Imported.</p>
                            <p>lace-up oxford styling, recycled rubber outsoles and 9-inch height, this Earthkeepers
                                City Premium style is an undeniably handsome boot. To complement its rustic, commanding
                                outer appearance,</p>
                            <span>DETAILS:</span>
                            <div class="product-fea">
                                <p>Premium burnished full-grain leather and suede upper</p>
                                <p>Leather is from a tannery rated Silver for its water, energy and waste-management
                                    practices</p>
                                <p>Leather lining and footbed for a premium feel and optimal comfort</p>
                                <p>SmartWool® faux shearling lining is made with 60% merino wool and 40% PET</p>
                                <p>Reflective insole board for additional warmth under foot</p>
                            </div>
                        </div>
                        <div id="tab-3" class="product-complete-info">
                            <h3>DESCRIPTION:</h3>
                            <p>With its beautiful premium leather, lace-up oxford styling, recycled rubber outsoles and
                                9-inch height, this Earthkeepers City Premium style is an undeniably handsome boot. To
                                complement its rustic, commanding outer appearance, we've paid attention to the inside
                                as well - by adding SmartWool® faux shearling to the linings and crafting the footbed
                                using our exclusive anti-fatigue comfort foam technology to absorb shock. Imported.</p>
                            <span>DETAILS:</span>
                            <div class="product-fea">
                                <p>100% organic cotton laces</p>
                                <p>SmartWool® fabric-lined anti-fatigue footbed provides superior, all-day comfort and
                                    climate control</p>
                                <p>Timberland® exclusive Gripstick™ and Green Rubber™ outsole is made with 42% recycled
                                    rubber</p>
                                <p>Premium burnished full-grain leather and suede upper</p>
                                <p>Leather is from a tannery rated Silver for its water, energy and waste-management
                                    practices</p>
                                <p>Leather lining and footbed for a premium feel and optimal comfort</p>
                                <p>SmartWool® faux shearling lining is made with 60% merino wool and 40% PET</p>
                                <p>Reflective insole board for additional warmth under foot</p>
                                <p>100% organic cotton laces</p>
                                <p>SmartWool® fabric-lined anti-fatigue footbed provides superior, all-day comfort and
                                    climate control</p>
                                <p>Timberland® exclusive Gripstick™ and Green Rubber™ outsole is made with 42% recycled
                                    rubber</p>
                            </div>
                        </div>
                    </div>
                    <!-- Responsive Tabs JS -->
                    <script src="{{ asset('js/jquery.responsiveTabs.js') }}" type="text/javascript"></script>

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#horizontalTab').responsiveTabs({
                                rotate: false,
                                startCollapsed: 'accordion',
                                collapsible: 'accordion',
                                setHash: true,
                                disabled: [3, 4],
                                activate: function(e, tab) {
                                    $('.info').html('Tab <strong>' + tab.id + '</strong> activated!');
                                }
                            });

                            $('#start-rotation').on('click', function() {
                                $('#horizontalTab').responsiveTabs('active');
                            });
                            $('#stop-rotation').on('click', function() {
                                $('#horizontalTab').responsiveTabs('stopRotation');
                            });
                            $('#start-rotation').on('click', function() {
                                $('#horizontalTab').responsiveTabs('active');
                            });
                            $('.select-tab').on('click', function() {
                                $('#horizontalTab').responsiveTabs('activate', $(this).val());
                            });

                        });
                    </script>
                </div>
                <!-- //product-details ---->

                <div class="special-products all-poroducts latest-products">
                    <div class="s-products-head">
                        <div class="s-products-head-left">
                            <h3>MORE FROM <span>{{ strtoupper($product->brand->name) }}</span></h3>
                        </div>
                        <div class="s-products-head-right">
                            <a href="/brands/{{ $product->brand->name }}"><span> </span>view all products</a>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                    <!----special-products-grids---->
                    <div class="special-products-grids grid grid-cols-3 gap-3">
                        @foreach ($related_products as $related)
                            <div class="flex flex-col items-center col-md-3 special-products-grid text-center w-full">
                                <a class="brand-name" href="#">
                                    <img src="{{ asset($related->brand->image) }}" title="name" />
                                </a>
                                <a class="product-here" href="/product/{{ $related->id }}">
                                    <img src="{{ asset($related->image) }}" title="product-name" /></a>
                                <h4><a href="/product/{{ $related->id }}">{{ $related->name }}</a></h4>
                                <a class="product-btn" href="/product/{{ $related->id }}">
                                    <span>{{ $related->price }}$</span>
                                    <small>GET NOW</small>
                                    <label></label>
                                </a>
                            </div>
                        @endforeach
                        <div class="clearfix"> </div>
                    </div>
                    <!---//special-products-grids---->
                </div>
                <!---//speical-products---->
            </div>
        </div>
        <!----content---->
    </div>
    <!----container---->

    <script>
        const minus = document.querySelector('#minus');
        const plus = document.querySelector('#plus');
        const qty = document.querySelector('#qty');

        const add_cart_btn = document.querySelector('#add_cart_btn');
        const pro_qty = document.querySelector('#pro_qty');

        const inputQty = document.querySelector('#inputQty');

        const panier = document.querySelector('#panier');

        plus.addEventListener('click', () => {
            qty.innerHTML = parseInt(qty.innerHTML) + 1;
            inputQty.value = qty.innerHTML;
        });
        minus.addEventListener('click', () => {
            if (qty.innerHTML <= 0) {
                return;
            }

            qty.innerHTML = parseInt(qty.innerHTML) - 1;
            inputQty.value = qty.innerHTML;
        });

        // add_cart_btn.addEventListener('click', () => {
        //     panier.innerHTML = parseInt(panier.innerHTML) + 1;
        //     return;
        // });

        const sizeSelect = document.querySelector('#sizeSelect');
        const inputSize = document.querySelector('#inputSize');

        sizeSelect.addEventListener('change', () => {
            inputSize.value = sizeSelect.value;
        });

        const addCartForm = document.querySelector('#add_cart_btn form');
        addCartForm.addEventListener('submit', () => {
            inputQty.value = qty.innerHTML;

            if (!sizeSelect.value) {
                e.preventDefault();
                alert('Please select a size');
                return false;
            }

            inputSize.value = sizeSelect.value;
        });
    </script>
@endsection
