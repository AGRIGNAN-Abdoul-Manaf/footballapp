@extends('layout.base')

@section('content')
    <h1> Créer un match</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('balls.store') }}" method="POST">
        @csrf

        <label for="date"> Date du match :</label>
        <input type="date" placeholder="Saisir la date du match..." value="{{ old('date') }}" id="date" name="date" required />

        <label for="time"> Heure du match :</label>
        <input type="time" placeholder="Saisir l'heure du match..." value="{{ old('time') }}" id="time" name="time" required />

        <label for="name"> Équipe 1 :</label>
        <input type="text" placeholder="Nom de la première équipe..." value="{{ old('name') }}" id="name" name="name" required />
        
        <label for="second_name"> Équipe 2 :</label>
        <input type="text" placeholder="Nom de la deuxième équipe..." value="{{ old('second_name') }}" id="second_name" name="second_name" required />

        <button type="submit"> Soumettre</button>
    </form>

    <style>
        /* Container du formulaire */
        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border: 2px solid #007bff;
            border-radius: 8px;
            background-color: #f9faff;
            font-family: Arial, sans-serif;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Titres */
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        /* Labels */
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #34495e;
        }

        /* Champs input */
        input[type="date"],
        input[type="time"],
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1.8px solid #bdc3c7;
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.3s, background-color 0.3s;
        }

        input[type="date"]:focus,
        input[type="time"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #007bff;
            background-color: #eef6ff;
        }

        /* Bloc d'erreurs */
        .alert.alert-danger {
            background-color: #ffe6e6;
            border: 1.5px solid #e74c3c;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            color: #c0392b;
        }

        .alert.alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Bouton */
        button[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 1.1rem;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* --- Responsive --- */
        @media (max-width: 768px) {
            form {
                max-width: 90%;
                padding: 15px;
            }

            h1 {
                font-size: 1.6rem;
            }

            button[type="submit"] {
                font-size: 1rem;
                padding: 12px;
            }
        }

        @media (max-width: 480px) {
            form {
                max-width: 95%;
                padding: 10px;
            }

            h1 {
                font-size: 1.3rem;
            }

            input[type="date"],
            input[type="time"],
            input[type="text"] {
                font-size: 0.9rem;
                padding: 10px;
            }

            button[type="submit"] {
                font-size: 0.95rem;
                padding: 10px;
            }
        }
    </style>
@endsection
