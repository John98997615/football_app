@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            /* display: flex;
            flex-direction: column
            align-items: center; */
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Football background elements */
        .football-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .football-bg svg {
            position: absolute;
            opacity: 0.13;
            width: 420px;
            height: 420px;
            left: 50%;
            top: 10%;
            transform: translateX(-50%);
        }

        .football-bg .goal {
            position: absolute;
            width: 120px;
            height: 60px;
            bottom: 8%;
            left: 8%;
            opacity: 0.18;
        }

        .football-bg .goal.right {
            left: auto;
            right: 8%;
            transform: scaleX(-1);
        }

        .login-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.22);
            padding: 2.7rem 2.2rem 2.2rem 2.2rem;
            max-width: 380px;
            width: 100%;
            margin: 40px auto;
            animation: fadeInDown 1s cubic-bezier(.68, -0.55, .27, 1.55);
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-60px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container h1 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 1.2rem;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 2.1rem;
            animation: popIn 0.8s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .login-container h1 .ball {
            width: 32px;
            height: 32px;
            vertical-align: middle;
            animation: bounce 1.2s infinite alternate;
        }

        @keyframes popIn {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes bounce {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-8px);
            }
        }

        .login-container label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2a5298;
            font-weight: 600;
            letter-spacing: 0.5px;
            font-size: 1rem;
            transition: color 0.3s;
        }

        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            background: #f0f4fa;
            margin-bottom: 0.8rem;
            font-size: 1rem;
            color: #1e3c72;
            box-shadow: 0 2px 8px rgba(42, 82, 152, 0.07);
            transition: box-shadow 0.3s, background 0.3s;
            outline: none;
        }

        .login-container input:focus {
            background: #e3eafc;
            box-shadow: 0 0 0 2px #2a5298;
        }

        .login-container button[type="submit"] {
            width: 100%;
            padding: 0.95rem 0;
            background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            font-size: 1.13rem;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(42, 82, 152, 0.15);
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            letter-spacing: 1px;
            margin-top: 0.5rem;
            animation: btnAppear 1.2s;
            position: relative;
            overflow: hidden;
        }

        .login-container button[type="submit"]:hover {
            background: linear-gradient(90deg, #2a5298 0%, #1e3c72 100%);
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 8px 24px rgba(42, 82, 152, 0.18);
        }

        @keyframes btnAppear {
            0% {
                opacity: 0;
                transform: scale(0.95);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 7px;
            margin-bottom: 1rem;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.2px;
            border: 1px solid transparent;
            text-align: center;
            animation: fadeInAlert 0.7s;
        }

        .alert-danger {
            background: #ffeaea;
            color: #c0392b;
            border-color: #e17055;
        }

        .alert-success {
            background: #eafaf1;
            color: #218c5b;
            border-color: #55efc4;
        }

        @keyframes fadeInAlert {
            0% {
                opacity: 0;
                transform: translateY(-15px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .login-container {
                padding: 1.3rem 0.7rem 1.1rem 0.7rem;
                max-width: 97vw;
            }

            .login-container h1 {
                font-size: 1.3rem;
            }

            .football-bg svg {
                width: 220px;
                height: 220px;
                top: 2%;
            }

            .football-bg .goal,
            .football-bg .goal.right {
                width: 60px;
                height: 30px;
                bottom: 2%;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <div class="football-bg">
        <!-- Football field circle -->
        <svg viewBox="0 0 420 420" fill="none">
            <ellipse cx="210" cy="210" rx="180" ry="180" stroke="#fff" stroke-width="8" />
            <ellipse cx="210" cy="210" rx="60" ry="60" stroke="#fff" stroke-width="4" />
            <rect x="60" y="170" width="300" height="80" stroke="#fff" stroke-width="4" fill="none"
                rx="30" />
        </svg>
        <!-- Left goal -->
        <svg class="goal" viewBox="0 0 120 60" fill="none">
            <rect x="10" y="20" width="100" height="20" rx="6" fill="#fff" />
            <rect x="10" y="20" width="100" height="20" rx="6" stroke="#1e3c72" stroke-width="3" />
            <line x1="10" y1="20" x2="10" y2="40" stroke="#1e3c72" stroke-width="3" />
            <line x1="110" y1="20" x2="110" y2="40" stroke="#1e3c72" stroke-width="3" />
        </svg>
        <!-- Right goal -->
        <svg class="goal right" viewBox="0 0 120 60" fill="none">
            <rect x="10" y="20" width="100" height="20" rx="6" fill="#fff" />
            <rect x="10" y="20" width="100" height="20" rx="6" stroke="#1e3c72" stroke-width="3" />
            <line x1="10" y1="20" x2="10" y2="40" stroke="#1e3c72" stroke-width="3" />
            <line x1="110" y1="20" x2="110" y2="40" stroke="#1e3c72" stroke-width="3" />
        </svg>
    </div>

    <div class="login-container">
        <h1>
            <span>Connexion</span>
            <svg class="ball" viewBox="0 0 32 32" fill="none">
                <circle cx="16" cy="16" r="15" fill="#fff" stroke="#1e3c72" stroke-width="2" />
                <polygon points="16,7 20,13 16,19 12,13" fill="#2a5298" />
                <circle cx="16" cy="16" r="4" fill="#1e3c72" />
            </svg>
        </h1>

        {{-- Success Message --}}
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required autocomplete="username"
                    value="{{ old('email') }}">
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required autocomplete="current-password">
            </div>
            <button type="submit">Se connecter</button>
        </form>
        <div class="text-center" style="margin-top: 1rem;">
            <a href="{{ route('password.request') }}"
               class="forgot-password-link"
               style="color: #2a5298; font-size: 0.98rem; text-decoration: underline; transition: color 0.2s;">
                Mot de passe oublié&nbsp;?
            </a>
        </div>
    </div>
@endsection
