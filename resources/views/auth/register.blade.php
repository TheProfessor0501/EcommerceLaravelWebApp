<x-guest-layout>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(30,30,30,0.8)), 
                        url('https://images.unsplash.com/photo-1554288245-0a7b7a2a52f2?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            max-width: 400px;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            border: 2px solid rgba(255,255,255,0.2);
        }

        .btn-primary {
            background-color: #ffffff;
            color: #000000;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #cccccc;
            transform: translateY(-2px);
        }

        a {
            color: #ffffff;
            text-decoration: none;
        }

        a:hover {
            color: #cccccc;
            text-decoration: underline;
        }

        label {
            color: #ffffff;
            font-weight: 500;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 0.75rem;
            width: 100%;
            background: rgba(255,255,255,0.05);
            color: #000000ff;
            transition: border-color 0.3s, background 0.3s;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            border-color: #000000ff;
            outline: none;
            background: rgba(255,255,255,0.1);
        }

        h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .text-white-placeholder::placeholder {
            color: rgba(255,255,255,0.7);
        }
    </style>

    <div class="form-container">
        <h2>🏋️ Register for Sport & Activewear Store</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full text-white-placeholder" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Enter your name"/>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full text-white-placeholder" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Enter your email"/>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full text-white-placeholder"
                                type="password"
                                name="password"
                                required autocomplete="new-password" placeholder="Enter password"/>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full text-white-placeholder"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password"/>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="mt-4">
                {!! NoCaptcha::display() !!}
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button class="ms-4 btn-primary">
                    {{ __('Register') }}
                </x-primary-button>
            </div>

            <div class="flex items-center justify-end mt-4">
                <a href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
            </div>
        </form>
    </div>

</x-guest-layout>
