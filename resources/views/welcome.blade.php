<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sports and Activewear Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            background: linear-gradient(135deg, #000000, #3a3a3a);
            min-height: 100vh;
        }

        header {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            background: rgba(109, 108, 108, 0.65);
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            box-shadow: 0 2px 6px rgba(255,255,255,0.1);
            z-index: 1000;
        }

        header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #9c9b9bff;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        nav a {
            color: #181717ff;
            text-decoration: none;
            padding: 0.5rem 1.4rem;
            border-radius: 4px;
            border: 1px solid transparent;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        nav a:hover {
            border: 1px solid #ffffff;
        }

        main {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(
                    rgba(0, 0, 0, 0.6),
                    rgba(0, 0, 0, 0.6)
                ),
                url('https://images.unsplash.com/photo-1599058917212-d750089bc07b?auto=format&fit=crop&w=1600&q=80')
                no-repeat center center/cover;
            color: white;
            text-align: center;
            flex-direction: column;
            padding: 2rem;
        }

        .hero h2 {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            font-weight: 700;
            animation: fadeInDown 1s ease-in-out;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.6;
            animation: fadeInUp 1.2s ease-in-out;
        }

        .btn-shop {
            background: #ffffff;
            color: #000000;
            padding: 0.8rem 2rem;
            border-radius: 4px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            animation: fadeIn 1.4s ease-in-out;
        }

        .btn-shop:hover {
            background: #000000;
            color: #ffffff;
            border: 1px solid #ffffff;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background-color: #000000;
            color: #ffffff;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

    </style>
</head>
<body>

    <header>
        <h1>🏋️ ActiveMotion Store</h1>

        @if (Route::has('login'))
            <nav>
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                        <a href="{{ route('shop.index') }}">Shop</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="hero">
        <h2>Unleash Your Active Style</h2>
        <p>Premium sportswear for athletes, gym enthusiasts, and everyday movers. Comfort meets performance — gear up today!</p>
        <a href="{{ route('shop.index') }}" class="btn-shop">Shop Activewear</a>
    </main>

    <footer>
        © 2025 ActiveMotion Sportswear | All Rights Reserved
    </footer>

</body>
</html>
