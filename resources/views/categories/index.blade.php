<x-app-layout>

    <style>
        /* Page Background */
        body {
            background: linear-gradient(
                rgba(0,0,0,0.85),
                rgba(0,0,0,0.85)
            ),
            url('https://images.unsplash.com/photo-1599058917212-d750089bc07f?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
            color: #191919ff;
        }

        /* Header */
        .sport-header {
            color: #232323ff !important;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Cards */
        .sport-card {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border-radius: 14px;
            transition: 0.25s;
        }

        .sport-card:hover {
            border-color: #ffffff;
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(255,255,255,0.10);
        }

        /* Titles */
        .sport-title {
            color: #292929ff;
            font-weight: 600;
        }

        /* Labels */
        label {
            color: #2f2f2fff !important;
            font-weight: 600;
        }

        /* Inputs */
        input {
            background: rgba(255,255,255,0.15) !important;
            border: 1px solid rgba(255,255,255,0.30) !important;
            color: #252525ff !important;
        }

        input:focus {
            border-color: #2b2b2bff !important;
            box-shadow: 0 0 0 2px rgba(255,255,255,0.35) !important;
        }

        /* Buttons */
        .sport-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            transition: 0.2s;
            font-weight: 600;
        }
        .sport-btn:hover {
            background-color: #302f2fff !important;
        }

        /* Table */
        table {
            border: 1px solid rgba(255,255,255,0.25);
        }

        thead {
            background: rgba(255,255,255,0.10);
        }

        thead th {
            color: #050505ff;
            font-weight: 600;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.10);
        }

        .delete-btn {
            color: #ff4b4b;
            font-weight: 600;
        }
        .delete-btn:hover {
            color: #ff1f1f;
        }
    </style>

    <x-slot name="header">
        <h2 class="sport-header text-xl leading-tight">
            🏋️ {{ __('Activewear Category Management') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Add Category -->
                <div class="sport-card shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-lg sport-title mb-4">Add New Category</h3>

                        @if ($errors->any())
                            <div class="mb-4">
                                <ul class="list-disc list-inside text-sm text-red-400">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-4 p-4 bg-green-700 text-white rounded-lg border border-green-400">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('categories.store') }}" method="POST">
                            @csrf

                            <div>
                                <x-input-label for="name" :value="__('Category Name')" />
                               <x-text-input 
                                id="name"
                                class="block mt-1 w-full"
                                type="text"
                                name="name"
                                required
                                autofocus
                            />

                            </div>

                            <div class="mt-4">
                                <button type="submit" class="sport-btn">
                                    Add Category
                                </button>
                            </div>

                        </form>

                    </div>
                </div>


                <!-- Category List -->
                <div class="sport-card shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg sport-title mb-4">Category List</h3>
                    
                </div>

            </div>
        </div>
    </div>

</x-app-layout>

