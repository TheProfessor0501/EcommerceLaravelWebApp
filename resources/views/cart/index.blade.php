<x-guest-layout>

    <style>
        /* Background */
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #191919ff;
        }

        /* Heading */
        h1 {
            color: #181818ff;
            font-weight: 700;
        }

        /* Table container */
        .sport-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }

        /* Table */
        table {
            border-color: rgba(255,255,255,0.2) !important;
            width: 100%;
        }

        thead {
            background: rgba(255,255,255,0.1) !important;
        }

        thead th {
            color: #302f2fff;
            font-weight: 600;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.05);
        }

        /* Buttons */
        .sport-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.2s;
        }

        .sport-btn:hover {
            background-color: #cfcfcf !important;
            color: #000000;
        }

        /* Remove button */
        .remove-btn {
            color: #ff4d4d;
            font-weight: 500;
        }

        .remove-btn:hover {
            color: #ff1a1a;
        }

        /* Clear cart link */
        .clear-btn {
            color: #ffffff;
            font-weight: 500;
        }

        .clear-btn:hover {
            color: #cccccc;
        }

        /* Empty state */
        .empty-text {
            color: #131212ff;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .shop-link {
            color: #181717ff;
            font-weight: 600;
        }

        .shop-link:hover {
            color: #cccccc;
        }
    </style>

    <div class="container mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold mb-6">🏋️ Your Shopping Cart</h1>

        {{-- Success/Error Alerts --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-black border border-green-300 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 text-black border border-red-300 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @if (Cart::count() > 0)

            <div class="sport-card">
                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th class="py-3 px-4 text-left">Product</th>
                            <th class="py-3 px-4 text-left">Price</th>
                            <th class="py-3 px-4 text-left">Quantity</th>
                            <th class="py-3 px-4 text-left">Subtotal</th>
                            <th class="py-3 px-4 text-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (Cart::content() as $item)
                            <tr class="border-b">
                                <td class="py-3 px-4">{{ $item->name }}</td>
                                <td class="py-3 px-4">${{ number_format($item->price, 2) }}</td>
                                <td class="py-3 px-4">{{ $item->qty }}</td>
                                <td class="py-3 px-4">${{ number_format($item->subtotal, 2) }}</td>

                                <td class="py-3 px-4">
                                    <form action="{{ route('cart.destroy', $item->rowId) }}"
                                          method="POST"
                                          onsubmit="return confirm('Remove this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="remove-btn">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        <tr class="font-bold border-t">
                            <td colspan="3" class="py-3 px-4 text-right">Total</td>
                            <td class="py-3 px-4">${{ Cart::total() }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Checkout + Clear Cart --}}
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('checkout.index') }}">
                    <button class="sport-btn">
                        Proceed to Checkout
                    </button>
                </a>

                <form action="{{ route('cart.clear') }}" method="POST"
                      onsubmit="return confirm('Clear the entire cart?');">
                    @csrf
                    @method('DELETE')

                    <button class="clear-btn text-sm">
                        Clear Cart
                    </button>
                </form>
            </div>

        @else
            {{-- Empty Cart Message --}}
            <p class="text-center empty-text mt-10">Your cart is empty 🏋️</p>

            <div class="text-center mt-4">
                <a href="{{ route('shop.index') }}" class="shop-link text-lg">
                    Continue Shopping
                </a>
            </div>
        @endif

    </div>

</x-guest-layout>
