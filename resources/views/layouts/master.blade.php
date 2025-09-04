<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE HTML>
<html>

<head>
    <title>Brnd-logo Website Template | Details :: w3layouts</title>
    {{--- fontawesome cdn ---}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    {{--- tailwind cdn ---}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --color-main-color: #F2262C;
        }
    </style>
    {{--- jQuery (necessary for Bootstrap's JavaScript plugins) ---}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/bootstrap.css') }}" rel='stylesheet' type='text/css' />
    {{--- custom theme files ---}}
    <link href="{{ asset('css/style.css') }}" rel='stylesheet' type='text/css' />
    {{--- start-smoth-scrolling ---}}
    <script type="text/javascript" src="{{ asset('js/move-top.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/easing.js') }}"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(".scroll").click(function(event) {
                event.preventDefault();
                $('html,body').animate({
                    scrollTop: $(this.hash).offset().top
                }, 1000);
            });
        });
    </script>
    {{--- start-smoth-scrolling ---}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
    </script>
    {{--- webfonts ---}}
    <link href='http://fonts.googleapis.com/css?family=Lato:100,300,400,700,900,100italic,300italic,400italic,700italic,900italic' rel='stylesheet' type='text/css'>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    {{--- start-top-nav-script ---}}
    <script>
        $(function() {
            var pull = $('#pull');
            menu = $('nav ul');
            menuHeight = menu.height();
            $(pull).on('click', function(e) {
                e.preventDefault();
                menu.slideToggle();
            });
            $(window).resize(function() {
                var w = $(window).width();
                if (w > 320 && menu.is(':hidden')) {
                    menu.removeAttr('style');
                }
            });
        });
    </script>
    <!----//End-top-nav-script---->
</head>

<body>
    {{-- @dd(Session::get('cart')[$product->id]['quantity']); --}}
    <!----container---->
    <div class="container" style="width: 80%;">
        <!----top-header---->
        <div class="top-header">
            <div class="logo">
                <a href="/"><img src="{{ asset('images/logo.png') }}" title="barndlogo" /></a>
            </div>
            <div class="top-header-info">
                <div class="top-contact-info">
                    <ul class="unstyled-list list-inline">
                        <li><span class="phone"> </span>090 - 334 55 77</li>
                        <li><span class="mail"> </span><a href="{{ route('contact.email') }}">info@shoes.com</a></li>
                        <div class="clearfix"> </div>
                    </ul>
                </div>
                @if (!request()->routeIs('login') && !request()->routeIs('register'))
                    <div class="cart-details">
                        <div class="add-to-cart">
                            <ul class="unstyled-list list-inline">
                                <li>
                                    <a href="{{ route('cart.index') }}">
                                        <span class="cart relative cursor-pointer">
                                            @php
                                                $cart = Session::get('cart', []);
                                                $totalQuantity = 0;
                                                foreach ($cart as $item) {
                                                    $totalQuantity += $item['quantity'];
                                                }
                                            @endphp
                                            <div id="panier" class="absolute top-[3px] right-[7px] flex justify-center items-center text-[10px] w-4 h-4 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                                {{-- {{ $product->id ? Session::get('cart')[$product->id]['quantity'] : 0 }} --}}
                                                {{-- {{ Session::get('cart')[$product->id]['quantity'] ?? 0 }} --}}
                                                {{ $totalQuantity }}
                                            </div>
                                        </span>
                                    </a>
                                    {{-- <ul class="cart-sub">
                                        <li>
                                            <p>0 Products</p>
                                        </li>
                                    </ul> --}}
                                </li>
                            </ul>
                        </div>
                        <div class="login-rigister">
                            <ul class="unstyled-list list-inline">
                                <li><a class="login" href="{{ route('login') }}">Login</a></li>
                                <li><a class="rigister" href="{{ route('register') }}">REGISTER <span> </span></a></li>
                                <div class="clearfix"> </div>
                            </ul>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                @endif
            </div>
            <div class="clearfix"> </div>
        </div>
        <!----//top-header---->
        <!---top-header-nav---->
        <div class="top-header-nav">
            {{-- @dd($cart) --}}
            <!----start-top-nav---->
            <nav class="top-nav main-menu">
                <ul class="top-nav">
                    <li><a href="/products">PRODUCTS </a><span> </span></li>
                    <li><a href="#">CAMPAINGS</a><span> </span></li>
                    <li><a href="#">SERVICES</a><span> </span></li>
                    <li><a href="#">BRANDS</a><span> </span></li>
                    <li><a href="#">ABOUT US</a></li>
                    <div class="clearfix"> </div>
                </ul>
                <a href="#" id="pull"><img src="{{ asset('images/nav-icon.png') }}" title="menu" /></a>
            </nav>
            <!----End-top-nav---->
            <!---top-header-search-box--->
            <div class="top-header-search-box">
                <form>
                    <input type="text" placeholder="Search" required / maxlength="22">
                    <input type="submit" value=" ">
                </form>
            </div>
            <!---top-header-search-box--->
            <div class="clearfix"> </div>
        </div>
    </div>
    <!--//top-header-nav---->

    @yield('content')

    <!----footer--->
    <div class="footer">
        <div class="container">
            <div class="col-md-3 footer-logo">
                <a href="index.html"><img src="{{ asset('images/flogo.png') }}" title="brand-logo" /></a>
            </div>
            <div class="col-md-7 footer-links">
                <ul class="unstyled-list list-inline">
                    <li><a href="#"> Faq</a> <span> </span></li>
                    <li><a href="#"> Terms and Conditions</a> <span> </span></li>
                    <li><a href="#"> Secure Payments</a> <span> </span></li>
                    <li><a href="#"> Shipping</a> <span> </span></li>
                    <li><a href="contact.html"> Contact</a> </li>
                    <div class="clearfix"> </div>
                </ul>
            </div>
            <div class="col-md-2 footer-social">
                <ul class="unstyled-list list-inline">
                    <li><a class="pin" href="#"><span> </span></a></li>
                    <li><a class="twitter" href="#"><span> </span></a></li>
                    <li><a class="facebook" href="#"><span> </span></a></li>
                    <div class="clearfix"> </div>
                </ul>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>
    <div class="clearfix"> </div>
    <!---//footer--->
    <!---copy-right--->
    <div class="copy-right">
        <div class="container">
            <p>Template by <a href="http://w3layouts.com/">W3layouts</a></p>
            <script type="text/javascript">
                $(document).ready(function() {
                    /*
                                    var defaults = {
                                        containerID: 'toTop', // fading element id
                                        containerHoverID: 'toTopHover', // fading element hover id
                                        scrollSpeed: 1200,
                                        easingType: 'linear'
                                    };
                                    */

                    $().UItoTop({
                        easingType: 'easeOutQuart'
                    });

                });
            </script>
            <a href="#" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
        </div>
    </div>
    <!--//copy-right--->
</body>
</html>
