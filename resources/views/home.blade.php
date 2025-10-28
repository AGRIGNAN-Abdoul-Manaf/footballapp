@extends('layout.base')

@section('content')
    <div class="text">
        <h1>Parcourir toutes<br> les équipes</h1>
        <p>Parcourez la liste de toutes les équipes du championnat de<br>Le nom d'un championnat fictif</p>
    </div>

    <div class="grid">
        <div class="team-card">
            <img src="Barcelona.png" alt="FC Barcelone Logo">
            <h3>FC Barcelone</h3>
            <p>Année de création: 2015</p>
            <p>Nombre de joueurs: 22 joueurs</p>
            <button><a href="{{route ('details1')}}">Détails de l'équipe</a></button>
        </div>
        <div class="team-card">
            <img src="madrid.png" alt="Real Madrid Logo">
            <h3>Real Madrid</h3>
            <p>Année de création: 2015</p>
            <p>Nombre de joueurs: 22 joueurs</p>
            <button><a href="{{route ('details2')}}">Détails de l'équipe</a></button>
        </div>
        <div class="team-card">
            <img src="Barcelona.png" alt="FC Barcelone Logo">
            <h3>FC Barcelone</h3>
            <p>Année de création: 2015</p>
            <p>Nombre de joueurs: 22 joueurs</p>
            <button><a href="{{route ('details1')}}">Détails de l'équipe</a></button>
        </div>
        <div class="team-card">
            <img src="madrid.png" alt="Real Madrid Logo">
            <h3>Real Madrid</h3>
            <p>Année de création: 2015</p>
            <p>Nombre de joueurs: 22 joueurs</p>
            <button><a href="{{route ('details2')}}">Détails de l'équipe</a></button>
        </div>
    </div>

    <button class="custom"><a href="{{ route('base1')}}">Ajouter une équipe</a></button>

    <style>
        /* Titre et texte */
        .text {
            text-align: center;
            margin: 30px auto;
        }
        .text h1 {
            font-size: 80px;
            color: black;
            margin-bottom: 10px;
        }
        .text p {
            font-size: 1rem;
            color: #555;
        }

        /* Grille responsive */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 15px;
        }

        /* Cartes des équipes */
        .team-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .team-card:hover {
            transform: translateY(-8px);
        }
        .team-card img {
            width: 100px;
            height: 100px;
            margin-bottom: 15px;
            object-fit: contain;
        }
        .team-card h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #007bff;
        }
        .team-card p {
            margin: 5px 0;
            font-size: 0.95rem;
            color: #444;
        }

        /* Bouton dans les cartes */
        .team-card button {
            margin-top: 10px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background-color: #007bff;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .team-card button:hover {
            background-color: #0056b3;
        }
        .team-card button a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        /* Bouton principal */
        .custom {
            display: block;
            margin: 30px auto;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            background-color: #28a745;
            cursor: pointer;
            transition: 0.3s;
        }
        .custom:hover {
            background-color: #218838;
        }
        .custom a {
            text-decoration: none;
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
        }

        /* Responsive pour mobile */
        @media (max-width: 600px) {
            .text h1 {
                font-size: 1.6rem;
            }
            .text p {
                font-size: 0.9rem;
            }
            .team-card img {
                width: 80px;
                height: 80px;
            }
        }
    </style>
@endsection
