@extends('layout.base')

@section('content')
<div class="eq">
    <h3>Pour ajouter une équipe, veuillez-vous connecter </h3>
    <button class="equipe"><a href="{{ route ('login')}}">Se connecter</a></button>
</div>
    <style>
        .eq{
            margin-left: 320px;
            margin-top: 70px;
            h3{
                font-size:  40px;
            }
            button{
                padding: 15px 30px;
                border: none;
                border-radius: 5px;
                font-size:  15px;
                background-color: #007bff;
                
            }
            button:hover{
                background-color: rgb(0,3,255);

            }
            a{
                text-decoration: none;
                color: #fff;
            }
        }

    </style>
@endsection