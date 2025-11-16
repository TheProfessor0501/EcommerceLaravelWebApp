<x-app-layout>

    {{-- SPORT & ACTIVEWEAR THEME --}}
    <style>
        body {
            background: linear-gradient(135deg, #000000, #3a3a3a);
            color: #282727ff;
        }

        .header-title {
            color: #191818ff;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sport-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.35);
        }

        h3 {
            color: #0b0b0bff;
        }

        hr {
            border-color: rgba(255, 255, 255, 0.25);
        }

        .info-box {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #201f1fff;
        }

        .sport-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            width: 100%;
            font-weight: 600;
            transition: 0.25s;
        }

        .sport-btn:hover {
            background-color: #000000 !important;
            color: #ffffff !important;
            border: 1px solid #ffffff;
            transform: scale(1.03);
        }

        .input-label {
            color: #2b2828ff;
        }

        .input-field {
            border-color: #282727ff;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .input-field:focus {
            border-color: #161515ff !important;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.15);
        }

        .order-summary div {
            color: #0d0d0dff;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl header-title leading-tight">
            {{ __('Checkout') }} 🏋️
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="sport-card overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- LEFT SIDE — SHIPPING INFO --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Shipping Details</h3>

                        @if ($errors->any())
                            <div class="mb-4 text-red-400">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf

                            {{-- Full Name --}}
                            <div>
                                <x-input-label class="input-label" for="shipping_name" :value="__('Full Name')" />
                                <x-text-input
                                    id="shipping_name"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_name"
                                    :value="old('shipping_name', auth()->user()->name)"
                                    required autofocus
                                />
                            </div>

                            {{-- Address --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_address" :value="__('Street Address')" />
                                <x-text-input
                                    id="shipping_address"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_address"
                                    :value="old('shipping_address')"
                                    required
                                />
                            </div>

                            {{-- City --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_city" :value="__('City')" />
                                <x-text-input
                                    id="shipping_city"
                                    class="block mt-1 w-full input-field"
                                    type="text"
                                    name="shipping_city"
                                    :value="old('shipping_city')"
                                    required
                                />
                            </div>

                            {{-- Phone --}}
                            <div class="mt-4">
                                <x-input-label class="input-label" for="shipping_phone" :value="__('Phone Number')" />
                                <x-text-input
                                    id="shipping_phone"
                                    class="block mt-1 w-full input-field"
                                    type="tel"
                                    name="shipping_phone"
                                    :value="old('shipping_phone')"
                                    required
                                />
                            </div>

                        </form>
                    </div>


                    {{-- RIGHT SIDE — ORDER SUMMARY --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Order Summary</h3>

                        <div class="space-y-2 order-summary">
                            @foreach (Cart::content() as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->name }} (x{{ $item->qty }})</span>
                                    <span>${{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <hr class="my-4">

                        <div class="flex justify-between font-bold text-lg text-white">
                            <span>Total</span>
                            <span>${{ $cartTotal }}</span>
                        </div>

                        <div class="mt-4 p-4 rounded info-box">
                            <p class="text-sm text-gray-200">
                                Payment Method: <strong>Cash on Delivery</strong><br>
                                Pay when your **sport and activewear items** arrive! 🛍️
                            </p>
                        </div>

                        <div class="mt-6">
                            <button type="submit" form="checkout-form" class="sport-btn">
                                Confirm Order 🏁
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
