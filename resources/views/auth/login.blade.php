@extends('layout.base')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0047ff, #00c6ff);
            font-family: "Segoe UI", Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
        }

        .login-container h1 {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #0047ff;
            margin-bottom: 10px;
        }

        .login-container p {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .alert-danger, .alert-success {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-left: 5px solid #a94442;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-left: 5px solid #28a745;
        }

        form div {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        input:focus {
            border-color: #0047ff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,71,255,0.2);
        }

        .forgot-password {
            display: block;
            text-align: right;
            font-size: 13px;
            margin-bottom: 15px;
            color: #0047ff;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #0047ff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button[type="submit"]:hover {
            background: #0037cc;
        }

        /* === Responsive === */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }

            .login-container h1 {
                font-size: 22px;
            }

            button[type="submit"] {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>

    <div class="login-container">
        <h1>Se connecter</h1>
        <p>Entrez vos identifiants pour accéder à votre espace administrateur</p>

        {{-- Messages de succès --}}
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

        {{-- Messages d'erreur --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
            </div>
            <div>
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
            </div>
            <a href="#" class="forgot-password">Mot de passe oublié ?</a>
            <button type="submit">Se connecter</button>
        </form>
    </div>
@endsection
