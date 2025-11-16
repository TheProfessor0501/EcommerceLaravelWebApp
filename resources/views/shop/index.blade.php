<x-guest-layout>

<style>
    /* GLOBAL PAGE STYLE - Black & White Activewear Theme */
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #000000, #1a1a1a);
        color: #292828ff;
    }

    h1 {
        color: #1c1c1cff;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* PRODUCT CARD */
    .product-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        transition: 0.3s ease-in-out;
        overflow: hidden;
    }

    .product-card:hover {
        border-color: #ffffff;
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(255, 255, 255, 0.1);
    }

    /* PRODUCT IMAGE */
    .product-image {
        background: rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        height: 13rem;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.3s ease-in-out;
    }

    .product-image img:hover {
        transform: scale(1.08);
    }

    /* BUTTON */
    .btn-sport {
        background-color: #ffffff;
        color: #000000;
        font-weight: 700;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }

    .btn-sport:hover {
        background-color: #d9d9d9;
        color: #000000;
    }

    /* TEXT STYLES */
    .category-text {
        color: #151414ff;
        opacity: 0.65;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
    }

    .price-text {
        color: #0b0b0bff;
        font-weight: 700;
        font-size: 1.3rem;
        margin-bottom: 0.25rem;
    }

    .stock-text {
        color: #0c0b0bff;
        font-size: 0.85rem;
        margin-bottom: 0.6rem;
    }

    .no-products {
        color: #0b0b0bff;
    }
</style>

<div class="container mx-auto px-5 py-12">
    <h1 class="text-4xl font-bold text-center mb-10">
        🏋️ Active Sportswear Collection
    </h1>

    @php
        // Example revised activewear-style product names
        $renamedProducts = [
            'T-Shirt' => 'AeroFlex Training Tee',
            'Shorts' => 'Velocity Sprint Shorts',
            'Hoodie' => 'ShadowCore Performance Hoodie',
            'Sweatpants' => 'PrimeMotion Joggers',
            'Leggings' => 'FlexElite Compression Leggings',
            'Tank Top' => 'PulseFit Muscle Tank',
            'Jacket' => 'StormGuard Windbreaker',
            'Shoes' => 'HyperStride Running Shoes',
            'Cap' => 'ProShield Sport Cap',
            'Socks' => 'UltraCush Sport Socks',
        ];
    @endphp

    <!-- PRODUCT GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($products as $product)
        <div class="product-card shadow-md">

            <!-- PRODUCT IMAGE -->
            <div class="w-full product-image">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <span class="text-gray-400 text-sm">No Image</span>
                @endif
            </div>

            <div class="p-4">
                @php
                    // Replace real product name with upgraded version if match found
                    $displayName = $renamedProducts[$product->name] ?? $product->name;
                @endphp

                <h3 class="font-semibold text-lg">{{ $displayName }}</h3>

                <p class="category-text">{{ $product->category->name ?? 'Uncategorized' }}</p>
                <p class="price-text">${{ number_format($product->price, 2) }}</p>
                <p class="stock-text">Stock: {{ $product->stock }}</p>

                <!-- ADD TO CART -->
                <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="btn-sport">
                        Add to Cart
                    </button>
                </form>
            </div>

        </div>
        @empty
            <p class="col-span-full text-center no-products">No sportswear items available.</p>
        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

</x-guest-layout>
