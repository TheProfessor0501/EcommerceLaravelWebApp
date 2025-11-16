<x-app-layout>

    <style>
        /* Background */
        body {
            background: linear-gradient(135deg, #000000, #222222);
            color: #ffffff;
        }

        /* Header title */
        .sport-header {
            color: #ffffff;
            font-weight: 700;
        }

        /* Form container */
        .sport-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(255,255,255,0.05);
            transition: 0.3s ease;
        }

        .sport-card:hover {
            border-color: #252525ff;
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(255,255,255,0.1);
        }

        /* Labels */
        label {
            color: #090909ff !important;
            font-weight: 600;
        }

        /* Inputs */
        input, textarea {
            border: 1px solid rgba(255,255,255,0.2) !important;
            background: rgba(255,255,255,0.05);
            color: #111111ff;
        }

        input::placeholder, textarea::placeholder {
            color: rgba(50, 50, 50, 0.5);
        }

        input:focus, textarea:focus {
            border-color: #121212ff !important;
            box-shadow: 0 0 0 2px rgba(255,255,255,0.2) !important;
            outline: none;
        }

        /* Buttons */
        .sport-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.2s ease-in-out;
        }

        .sport-btn:hover {
            background-color: #cfcfcf !important;
            color: #000000;
        }

        .cancel-link {
            color: #0b0b0bff;
            font-weight: 500;
        }

        .cancel-link:hover {
            color: #0a0a0aff;
        }
    </style>

    <x-slot name="header">
        <h2 class="sport-header text-xl leading-tight">
            🏋️ {{ __('Add New Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sport-card overflow-hidden sm:rounded-lg">
                <div class="p-6">

                    {{-- Errors --}}
                    @if ($errors->any())
                        <div class="mb-4">
                            <ul class="list-disc list-inside text-sm text-red-500">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full"
                                type="text" name="name" :value="old('name')" required autofocus 
                                placeholder="Enter product name" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description"
                                class="block mt-1 w-full rounded-md shadow-sm"
                                placeholder="Enter product description">{{ old('description') }}</textarea>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" class="block mt-1 w-full"
                                type="number" step="0.01" name="price" required :value="old('price')"
                                placeholder="Enter price" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="stock" :value="__('Stock')" />
                            <x-text-input id="stock" class="block mt-1 w-full"
                                type="number" name="stock" required :value="old('stock')"
                                placeholder="Enter stock quantity" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('products.index') }}" class="cancel-link mr-4">
                                {{ __('Cancel') }}
                            </a>

                            <button class="sport-btn">
                                🏋️ {{ __('Save Product') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</x-app-layout>
