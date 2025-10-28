@extends('layout.base')

@section('content')
    <div class="container">
        <header class="header">
            <h1>Parcourir tous les <br> matchs prévus</h1>
            <p>Parcourez la liste de tous les matchs prévus du championnat de Nom d'un championnat fictif</p>
        </header>

        <div class="match-grid">
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
            
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>

            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
        </div>
        <div class="match-grid">
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
            
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>

            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
        </div>
        <div class="match-grid">
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
            
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>

            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
        </div>
        <div class="match-grid">
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
            
            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>

            <div class="match-card">
                <div class="match-details">
                    <img src="Barcelona.png" alt="">
                    <span class="team-name">FC Barcelone</span>
                    <span class="score">0-0</span>
                    <img src="madrid.png" alt="">
                    <span class="team-name">Real Madrid</span>
                </div>
                <div class="match-info">
                    <p>Date du match : 23/12/2024 10:00</p>
                </div>
            </div>
        </div>
        <button class="custom"><a href="{{ route('balls.index')}}">Ajouter un macth</a></button>

    </div>
    <style>
        .container {
            width: 100%;
            max-width: 1200px;
            margin-left: 100px;
            
        }

        .header {
            text-align: center;
            margin-bottom: 40px;

        }

        .header h1 {
            font-size: 70px;
            font-weight: 900;
            color: black;
            margin-bottom: 20px;
        }

        .header p {
            font-size: 1.2rem;
            color: #333;
        }

        .match-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-left: 100px;
            margin-top: 50px;
        }

        .match-card {
            background-color: #fff;
            border-radius: 8px;
            border: 1px solid #6e6d6d;
            padding: 1px 35px;
            text-align: center;
        }
        
        .match-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 1.2rem;
            gap: 10px;
            
        
        }
        img{
            height: 35px;
            margin-left: 10px;
            margin-right: 10px;
            
            
        }
        .team-name {
            font-weight: bold;
            color: #333;
            font-size: 0.9rem;
            
        }

        .score {
            font-weight: normal;
            color: #ca2929;
            padding: 0 20px;
            
        }

        .match-info {
            font-size: 0.9rem;
            color: #888;
        }

        .match-info p {
            margin: 0;
        }
        .custom {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 25px;
            margin-top: 100px;
            margin-left: 550px;
        }
        .custom a{
            text-decoration:none;
            color:#fff;
        }

        .custom:hover {
            background: rgb(0,3,255);
        }

    </style>

@endsection