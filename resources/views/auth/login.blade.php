<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventori UD. Kimia Utama Sari</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #8B5A2B 0%, #D2B48C 35%, #F5DEB3 65%, #8B5A2B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 150%;
            height: 150%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Cpath d='M0,300 C300,200 600,400 900,250 C1050,150 1200,350 1200,350 L1200,600 L0,600 Z' fill='rgba(139,90,43,0.3)'/%3E%3C/svg%3E") no-repeat;
            background-size: cover;
            animation: wave 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -20%;
            width: 150%;
            height: 150%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Cpath d='M1200,300 C900,400 600,200 300,350 C150,450 0,250 0,250 L0,0 L1200,0 Z' fill='rgba(245,222,179,0.4)'/%3E%3C/svg%3E") no-repeat;
            background-size: cover;
            animation: wave 10s ease-in-out infinite reverse;
        }

        @keyframes wave {
            0%, 100% {
                transform: translateX(0) translateY(0) rotate(0deg);
            }
            33% {
                transform: translateX(30px) translateY(-30px) rotate(1deg);
            }
            66% {
                transform: translateX(-20px) translateY(20px) rotate(-1deg);
            }
        }

        .login-container {
            background: rgba(139, 90, 43, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 60px 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            width: 450px;
            max-width: 90vw;
            position: relative;
            z-index: 10;
        }

        .title {
            color: white;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: white;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: none;
            border-radius: 10px;
            background: rgba(245, 222, 179, 0.9);
            font-size: 16px;
            color: #5D4037;
            transition: all 0.3s ease;
        }

        .form-input::placeholder {
            color: rgba(139, 90, 43, 0.6);
        }

        .form-input:focus {
            outline: none;
            background: rgba(245, 222, 179, 1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .checkbox {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            accent-color: #8B5A2B;
        }

        .forgot-password {
            color: #F5DEB3;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: white;
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #5D4037 0%, #3E2723 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            letter-spacing: 1px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #4E342E 0%, #2E1A14 100%);
        }

        .login-button:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 40px 30px;
                margin: 20px;
            }
            
            .title {
                font-size: 24px;
            }
            
            .form-input {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1 class="title">Sistem Inventori UD. Kimia Utama Sari</h1>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    placeholder="Masukan Email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                >
                @error('email')
                    <span style="color: #FFB3B3; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Masukan Password"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <span style="color: #FFB3B3; font-size: 14px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember" class="checkbox" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" style="color: white; font-size: 14px; margin-right: auto;">Remember me</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-password">
                        Lupa Password? <strong>Daftar</strong>
                    </a>
                @endif
            </div>

            <button type="submit" class="login-button">
                LOGIN
            </button>
        </form>
    </div>
</body>
</html>