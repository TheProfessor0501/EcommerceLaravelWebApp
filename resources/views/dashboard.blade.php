<x-app-layout>
    <style>
        /* GLOBAL - Black & White Activewear Theme */
        body {
            background: linear-gradient(
                rgba(0, 0, 0, 0.92),
                rgba(35, 35, 35, 0.92)
            ),
            url('https://images.unsplash.com/photo-1599058917212-d750089bc07f?auto=format&fit=crop&w=1600&q=80')
            no-repeat center/cover;
            background-attachment: fixed;
            color: #1b1919ff;
            font-family: "Poppins", sans-serif;
        }

        /* HEADER */
        .sport-header {
            color: #141313ff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* DASHBOARD CARD */
        .sport-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            backdrop-filter: blur(6px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.35);
            transition: 0.3s ease;
        }

        .sport-card:hover {
            border-color: #ffffff;
            box-shadow: 0 10px 28px rgba(255,255,255,0.12);
            transform: translateY(-6px);
        }

        /* TEXT INSIDE THE CARD */
        .sport-text {
            color: #060606ff;
            font-size: 1.15rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
    </style>

    <x-slot name="header">
        <h2 class="sport-header text-xl leading-tight">
            🏋️ {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sport-card overflow-hidden sm:rounded-lg">
                <div class="p-6 sport-text">
                    {{ __("You're logged in! Welcome to your Sport & Activewear Dashboard 🏃‍♂️") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
