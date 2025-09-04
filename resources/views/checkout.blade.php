@extends('layouts.master')

@section('content')
    <div class="container mb-20 py-6" style="width: 80%;">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Checkout</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Billing Details -->
            <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Billing Information</h2>
                <form class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" placeholder="First Name" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500" value="{{ $user->first_name }}" disabled>
                        <input type="text" placeholder="Last Name" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500" value="{{ $user->last_name }}" disabled>
                    </div>
                    <input type="email" placeholder="Email Address" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500" value="{{ $user->email }}" disabled>
                    <input type="text" placeholder="Street Address" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500">
                    <div class="grid grid-cols-3 gap-4">
                        <input type="text" placeholder="City" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500">
                        <input type="text" placeholder="State" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500">
                        <input type="text" placeholder="ZIP Code" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500">
                    </div>
                    <input type="tel" placeholder="Phone Number" class="border rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500">
                </form>
            </div>

            <!-- Order Summary -->
            <div class="bg-white p-6 rounded-2xl shadow">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">Order Summary</h2>
                <ul class="divide-y divide-gray-200 mb-4">
                    @foreach($cart as $item)
                        <li class="flex justify-between py-2">
                        <span>{{ $item['name'] }}</span>
                        <span>{{ $item['price'] }}</span>
                    </li>
                    @endforeach
                </ul>
                <div class="flex justify-between font-bold text-lg border-t pt-2">
                    <span>Total</span>
                    <span>{{ $total }}</span>
                </div>
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <button class="mt-6 w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition">
                        Place Order
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
