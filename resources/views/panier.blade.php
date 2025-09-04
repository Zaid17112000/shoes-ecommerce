@extends('layouts.master')

@section('content')
    @if (request()->session()->has('success'))
        <p class="bg-[#D1E7DD] text-[#0A3622] py-5 px-5 max-w-[78%] rounded-2xl"
            style="margin-inline: auto; margin-block: 20px;">{{ session('success') }}</p>
    @endif

    @php $total_items = 0; @endphp
    {{-- @foreach ($panier as $item)
        @php $total_items += $item->quantity @endphp
    @endforeach --}}
    @foreach (Session::get('cart', []) as $item)
        @php $total_items += $item['quantity'] @endphp
    @endforeach

    <header class="text-[20px] font-medium max-w-[77.5%] mx-auto my-5">
        <h2 class="-fs20 -m -phm -pvxs">Panier ({{ $total_items }})</h2>
    </header>

    @if ($total_items > 0)
        <div class="bg-white max-w-[77.5%] mx-auto">
            <div class="flex gap-6 mb-20">
                <!-- Cart Items -->
                <div class="flex-1 bg-white rounded-lg p-5">
                    @php $total = 0; @endphp
                    {{-- @foreach ($panier as $item)
                        <!-- Cart Item 1 -->
                        <div class="my-6">
                            <div class="flex gap-4">
                                <!-- Product Image -->
                                <div class="w-16 h-22 bg-black rounded-lg flex items-center justify-center flex-shrink-0">
                                    <img src="{{ $item->product->image }}" alt="">
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1">
                                    <h3 class="text-sm m-0 font-medium text-gray-900 mb-1">
                                        {{ $item->product->name }}
                                    </h3>
                                    <p class="text-sm text-gray-500 mb-2">Size: 5 Ans</p>

                                    <!-- Stock and Express Info -->
                                    <div class="flex items-center gap-4 mb-3">
                                        <span class="text-red-500 text-xs flex items-center">
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                                            5 articles seulement
                                        </span>
                                    </div>

                                    <!-- Remove Button -->
                                    <form action="{{ route('cart.destroy') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->product_id }}">
                                        <button class="text-orange-500 text-sm flex items-center hover:text-orange-600"
                                            style="color: #F2262C">
                                            <i class="fa-solid fa-trash-can" style="margin-right: 5px"></i>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>

                                <!-- Price and Quantity -->
                                <div class="flex flex-col items-end gap-4">
                                    <!-- Price -->
                                    <div class="text-right">
                                        <div class="text-lg font-semibold text-gray-900">
                                            {{ $item->product->price }} Dhs
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm text-gray-400 line-through">
                                                49.00 Dhs
                                            </span>
                                            <span class="text-xs bg-red-100 text-red-600 px-1 rounded">
                                                -69%
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div id="pro_qty" class="pro-qty">
                                        <div class="flex space-x-2">
                                            <div id="minus"
                                                class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                                -
                                            </div>
                                            <span id="qty" style="margin: 0">{{ $item->quantity }}</span>
                                            <div id="plus"
                                                class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                                +
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (!$loop->last)
                            <div class="border border-[#d4d4d6]"></div>
                        @endif
                        @php $total += $item->quantity * $item->product->price; @endphp
                    @endforeach --}}
                    @foreach (Session::get('cart', []) as $item)
                        <!-- Cart Item 1 -->
                        <div class="my-6">
                            <div class="flex gap-4">
                                <!-- Product Image -->
                                <div class="w-16 h-22 bg-black rounded-lg flex items-center justify-center flex-shrink-0">
                                    <img src="{{ $item['image'] }}" alt="">
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1">
                                    <h3 class="text-sm m-0 font-medium text-gray-900 mb-1">
                                        {{ $item['name'] }}
                                    </h3>
                                    <p class="text-sm text-gray-500 mb-2">Size: 5 Ans</p>

                                    <!-- Stock and Express Info -->
                                    <div class="flex items-center gap-4 mb-3">
                                        <span class="text-red-500 text-xs flex items-center">
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                                            5 articles seulement
                                        </span>
                                    </div>

                                    <!-- Remove Button -->
                                    <form action="{{ route('cart.destroy') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item['id'] }}">
                                        <button class="text-orange-500 text-sm flex items-center hover:text-orange-600"
                                            style="color: #F2262C">
                                            <i class="fa-solid fa-trash-can" style="margin-right: 5px"></i>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>

                                <!-- Price and Quantity -->
                                <div class="flex flex-col items-end gap-4">
                                    <!-- Price -->
                                    <div class="text-right">
                                        <div class="text-lg font-semibold text-gray-900">
                                            {{ $item['price'] }} Dhs
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm text-gray-400 line-through">
                                                49.00 Dhs
                                            </span>
                                            <span class="text-xs bg-red-100 text-red-600 px-1 rounded">
                                                -69%
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div id="pro_qty" class="pro-qty">
                                        <div class="flex space-x-2">
                                            <div id="minus"
                                                class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                                -
                                            </div>
                                            <span id="qty" style="margin: 0">{{ $item['quantity'] }}</span>
                                            <div id="plus"
                                                class="flex justify-center items-center w-6 h-6 bg-[#F2262C] rounded-full text-white cursor-pointer">
                                                +
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (!$loop->last)
                            <div class="border border-[#d4d4d6]"></div>
                        @endif
                        {{-- @php $total += $item->quantity * $item->product->price; @endphp --}}
                        @php $total += $item['quantity'] * $item['price']; @endphp
                    @endforeach
                </div>

                <div class="border border-r-[#F2262C]"></div>

                <!-- Order Summary -->
                <div class="w-80" style="margin-right: 20px">
                    <div class="bg-white rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">RÉSUMÉ DU PANIER</h3>

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="text-xl font-semibold" id="subtotal">{{ $total }} Dhs</span>
                        </div>

                        <form action="{{ route('checkout') }}">
                            @csrf
                            <button class="w-full bg-[#F2262C] hover:bg-[#5B5B5B] text-white font-semibold py-3 px-4 rounded-lg transition-colors"
                                style="color: white">
                                Commander (<span id="order-total">{{ $total }}</span> Dhs)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="flex flex-col items-center justify-center min-h-[60vh] bg-white text-center p-10 mb-20 max-w-[77.5%] mx-auto">
            <!-- Cart Icon -->
            <div class="mb-6">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-orange-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m13-9l2 9m-5-9v9" />
                    </svg>
                </div>
            </div>

            <!-- Message -->
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Votre panier est vide!</h2>
            <p class="text-gray-500 mb-6">Parcourez nos catégories et découvrez nos meilleures offres!</p>

            <!-- CTA Button -->
            <a href="/products" class="px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg shadow hover:bg-orange-600 hover:text-white transition">
                Commencez vos achats
            </a>
        </div>
    @endif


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
            // inputQty.value = qty.innerHTML;
        });
        minus.addEventListener('click', () => {
            if (qty.innerHTML <= 0) {
                return;
            }

            qty.innerHTML = parseInt(qty.innerHTML) - 1;
            // inputQty.value = qty.innerHTML;
        });

        // add_cart_btn.addEventListener('click', () => {
        //     panier.innerHTML = parseInt(panier.innerHTML) + 1;
        //     return;
        // });
    </script>
@endsection
