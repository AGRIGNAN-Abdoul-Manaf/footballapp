@extends('layout.base')

@section('content')
    <h1 class="title"> Ajouter et gérer les matchs</h1>
    
    <div class="actions-top">
        <a href="{{ route('balls.create') }}" class="btn-create">
             Créer un match
        </a>
    </div>

    @if ($message = Session::get('success'))
        <p class="alert-success">
            {{ $message }}
        </p>
    @endif

    <div class="matches-container">
        @foreach ($balls as $ball)
            <div class="card">
                <h2>Match du {{ $ball->date }}</h2>
                <p><b> Heure :</b> {{ $ball->time }}</p>
                <p><b> Équipe 1 :</b> {{ $ball->name }}</p>
                <p><b> Équipe 2 :</b> {{ $ball->second_name }}</p>

                <div class="card-actions">
                    <a href="{{ route('balls.show', $ball->id) }}" class="btn">Détails</a>
                    <a href="{{ route('balls.edit', $ball->id) }}" class="btn btn-warning">Modifier</a>
                    
                    <form action="{{ route('balls.destroy',$ball->id) }}" method="post" 
                          onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce match ? Cette action sera irréversible !')" 
                          class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .title {
            text-align: center;
            margin: 20px 0;
            font-size: 2rem;
            color: #333;
        }

        .actions-top {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-create {
            background-color: #007bff;
            color: #fff;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 16px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-create:hover {
            background-color: #0056b3;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin: 10px auto;
            width: 90%;
            max-width: 600px;
            text-align: center;
            font-weight: bold;
        }

        .matches-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .card h2 {
            margin: 0 0 15px;
            font-size: 1.3rem;
            color: #007bff;
        }

        .card-actions {
            margin-top: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: 0.3s;
            text-align: center;
        }

        .btn-warning {
            background: #ffc107;
            color: black;
        }

        .btn-danger {
            background: #dc3545;
            border: none;
            cursor: pointer;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .title {
                font-size: 1.6rem;
            }

            .btn-create {
                display: block;
                width: 90%;
                margin: auto;
            }

            .card-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .title {
                font-size: 1.3rem;
            }

            .card h2 {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection
