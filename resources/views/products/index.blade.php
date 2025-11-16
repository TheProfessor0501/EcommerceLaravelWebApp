<x-app-layout>
    <style>
        /* Page background */
        body {
            background: linear-gradient(
                rgba(0, 0, 0, 0.85),
                rgba(50, 50, 50, 0.85)
            ),
            url('https://images.unsplash.com/photo-1599058917212-d750089bc07b?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
            color: #0a0a0aff;
        }

        /* Header text */
        .sport-header {
            color: #151414ff;
            letter-spacing: 1px;
        }

        /* Main container */
        .sport-box {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
        }

        /* Table styles */
        table {
            background: rgba(255, 255, 255, 0.08);
        }

        table thead {
            background: rgba(255, 255, 255, 0.15);
        }

        table thead th {
            color: #1f1f1fff;
            font-weight: 600;
        }

        table tbody tr {
            transition: 0.2s;
            color: #2a2929ff;
        }

        table tbody tr:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        /* Links */
        .sport-link {
            color: #b3e5ff;
            font-weight: 500;
            transition: 0.2s;
        }

        .sport-link:hover {
            color: #66d1ff;
        }

        /* Action Buttons */
        .sport-btn {
            background: #ffffff !important;
            color: #000000 !important;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            transition: 0.2s ease-in-out;
        }

        .sport-btn:hover {
            background: #000000 !important;
            color: #ffffff !important;
            border: 1px solid #ffffff;
        }

        /* Delete button */
        .delete-btn {
            color: #ff6b6b;
            font-weight: 500;
        }

        .delete-btn:hover {
            color: #ff3b3b;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl sport-header leading-tight">
            🏋️ {{ __('Sport & Activewear Product Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sport-box overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex justify-end mb-4">
                        <a href="{{ route('products.create') }}">
                            <button class="sport-btn">
                                ➕ Add New Activewear
                            </button>
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-200 text-green-900 border border-green-300 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-600 rounded-lg overflow-hidden">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 border-b">Product</th>
                                    <th class="py-3 px-4 border-b">Price</th>
                                    <th class="py-3 px-4 border-b">Stock</th>
                                    <th class="py-3 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="py-3 px-4 border-b">{{ $product->name }}</td>
                                        <td class="py-3 px-4 border-b">${{ number_format($product->price, 2) }}</td>
                                        <td class="py-3 px-4 border-b">{{ $product->stock }}</td>
                                        <td class="py-3 px-4 border-b">

                                            <a href="{{ route('products.edit', $product->id) }}" class="sport-link mr-3">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                                                  class="inline-block"
                                                  onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">
                                                    Delete
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-4 border-b text-center text-gray-300">
                                            No products available 🏃‍♂️
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
