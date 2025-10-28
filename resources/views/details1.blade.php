@extends('layout.base')

@section('content')
    <main class="content-area">
        <div class="team-info-section">
            <div class="team-logo">
                <img src="Barcelona.png" alt="FC Barcelona logo">
            </div>
            <div class="team-details">
                <h1>FC Barcelone</h1>
                <p><strong>Année de création:</strong> 2025</p>
                <p><strong>Nombre joueurs:</strong> 22 joueurs</p>
                <p class="description">Lorem ipsum is simply dummy text of the printing and typesetting industry. Lorem ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
            </div>
        </div>

        <div class="players-section">
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
            </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                    </div>
                <button class="details-button">Détails du joueur</button>
            </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                     <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
            </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
            </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
             </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="player-photo">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
            </div>
            <div class="player-card">
                <img src="lamine.jpeg" alt="Lamine Yamal" class="">
                <div class="player-details">
                    <p class="player-name">LAMINE YAMAL</p>
                    <p class="player-age">19 ans</p>
                </div>
                <button class="details-button">Détails du joueur</button>
            </div>
        </div>

    </main>
    <style>
        .team-info-section {
            display: flex;
            align-items: flex-start;
            gap: 70px;
            margin-bottom: 40px;
            margin-left: 90px;
            margin-top: 110px;
        }

        .team-info-section .team-logo {
            
            padding: 20px;
            
           
        }

        .team-info-section .team-logo img {
            width: 300px;
            height: auto;
        }

        .team-info-section .team-details h1 {
            margin: 0 0 10px 0;
            font-size: 2.5em;
            font-weight: bold;
        }

        .team-info-section .team-details p {
            margin: 5px 0;
            line-height: 1.6;
        }

        .team-info-section .team-details .description {
            max-width: 600px;
            color: #666;
            font-size: 0.9em;
        }


        .players-section{
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
            padding-top: 50px;
            gap: 20px;
            justify-content: center;


        }

        .player-card{
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            padding-bottom: 15px;
            border: 1px solid #ddd;
            

            p{
                font-size: 14px;
                margin: 0;
                line-height: 1.2;

            }
        }

        .player-card .details-button {
            background-color: transparent;
            color: #007bff;
            border: 1px solid #007bff;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8em;
            font-weight: bold;
        }


        .player-card:hover {
            transform: translateY(-5px);
            
        }
        .player-card .details-button:hover {
            background-color: #007bff;
            color: white;
        }
        .player-card img {
            width: 100%;
            height: auto;
            display: block;
            margin-bottom: 10px;

        }
        .player-card .player-details {
            padding: 0 10px;
        }

        .player-card .player-name {
            font-weight: bold;
            margin: 0;
            font-size: 0.9em;
        }

        .player-card .player-age {
            color: #888;
            font-size: 0.8em;
            margin: 5px 0 10px 0;
        }

        

    </style>


@endsection