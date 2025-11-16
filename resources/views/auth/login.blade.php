<x-guest-layout>
    <style>
        /* Page background */
        body {
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            background: linear-gradient(135deg, #000000, #1a1a1a),
                        url('https://images.unsplash.com/photo-1598970434795-0c54fe7c0642?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* Form wrapper */
        .form-container {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 12px 30px rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.8);
        }

        /* Header */
        h2 {
            text-align: center;
            color: #292828ff;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 2rem;
            letter-spacing: 0.5px;
        }

        /* Labels */
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #232222ff;
        }

        /* Inputs */
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1.5px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.05);
            color: #000000ff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #000000ff;
            background: rgba(255,255,255,0.1);
            outline: none;
            box-shadow: 0 0 10px rgba(255,255,255,0.2);
        }

        /* Placeholder */
        .text-white-placeholder::placeholder {
            color: rgba(255,255,255,0.6);
        }

        /* Checkbox */
        input[type="checkbox"] {
            accent-color: #ffffff;
        }

        .remember-text {
            color: #1f1f1fff;
            font-size: 0.875rem;
        }

        /* Button */
        .btn-primary {
            width: 100%;
            background-color: #ffffff;
            color: #000000;
            padding: 0.85rem;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #e0e0e0;
            transform: translateY(-2px);
        }

        /* Links */
        a {
            color: #242222ff;
            font-size: 0.875rem;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #cccccc;
            text-decoration: underline;
        }

        /* reCAPTCHA */
        .captcha-container {
            margin: 1.5rem 0;
        }

        /* Form spacing */
        .form-group {
            margin-bottom: 1.5rem;
        }
    </style>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="form-container">
        <h2>🏋️ Sport & Activewear Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block w-full text-white-placeholder" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email"/>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="form-group">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block w-full text-white-placeholder" type="password" name="password" required autocomplete="current-password" placeholder="Enter password"/>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- reCAPTCHA -->
            <div class="captcha-container">
                {!! NoCaptcha::display() !!}
            </div>

            <!-- Remember Me -->
            <div class="form-group flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-white shadow-sm focus:ring-white" name="remember">
                <label for="remember_me" class="ms-2 remember-text">{{ __('Remember me') }}</label>
            </div>

            <!-- Actions -->
            <div class="flex flex-col space-y-3 mt-4">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"> {{ __('Forgot your password?') }} </a>
                @endif

                <x-primary-button class="btn-primary">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
