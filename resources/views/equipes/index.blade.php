@extends('layout.base')

@section('content')
    <h1 class="title">⚽ Parcourir toutes les équipes prévues</h1>
    
    <a href="{{ route('equipes.create') }}" class="btn-create">
         Créer une équipe
    </a>

    @if ($message = Session::get('success'))
        <p class="alert-success">
            {{ $message }}
        </p>
    @endif

    <div class="equipes-container">
        @foreach ($equipes as $equipe)
            <div class="card">
                <h2>{{ $equipe->name }}</h2>
                <p><b>📅 Année de création :</b> {{ $equipe->year }}</p>
                <p><b>👥 Nombre de joueurs :</b> {{ $equipe->number }}</p>

                <div class="actions">
                    <a href="{{ route('equipes.show', $equipe->id) }}" class="btn">Détails</a>
                    <a href="{{ route('equipes.edit', $equipe->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('equipes.destroy',$equipe->id) }}" method="post" 
                          onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette équipe ? Cette action sera irréversible !')" 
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
            color: #333;
            font-size: 2rem;
        }

        .btn-create {
            display: block;
            margin: 15px auto;
            padding: 12px 20px;
            background: #28a745;
            color: white;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            width: fit-content;
            transition: 0.3s;
        }

        .btn-create:hover {
            background: #218838;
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

        .equipes-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .card h2 {
            margin: 0 0 15px;
            color: #007bff;
            font-size: 1.3rem;
        }

        .actions {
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

        .btn:hover {
            opacity: 0.9;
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

        .inline-form {
            display: inline;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .title {
                font-size: 1.6rem;
            }

            .card {
                padding: 15px;
            }

            .btn-create {
                width: 90%;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .title {
                font-size: 1.4rem;
            }

            .card h2 {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection
