@extends('layout.base')

@section('content')
    <h1>Créer une équipe</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipes.store') }}" method="POST">
        @csrf

        <label for="name">Nom de l'équipe :</label>
        <input type="name"  placeholder="Saisir le nom de l'équipe..." value="{{ old('name') }}" id="name" name="name" />

        <label for="year">Année de création :</label>
        <input type="year"  placeholder="Saisir l'année de création de l'équipe..." value="{{ old('year') }}" id="year" name="year" />
        
        <label for="number">Nombre de joueurs :</label>
        <input type="number"  placeholder="Saisir le nombre de joueurs de l'équipe..." value="{{ old('number') }}" id="number" name="number" />

        
        <button type="submit">
            Soumettre
        </button>
    </form>

    
@endsection