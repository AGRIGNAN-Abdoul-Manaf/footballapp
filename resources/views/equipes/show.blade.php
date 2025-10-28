equipe@extends('layout.base')

@section('content')
    <h1>Détails de l'équipe</h1>

    <b>Nom de l'équipe :</b> {{ $equipe->name }}<br />
    <b>Année de création :</b> {{ $equipe->year }}<br />
    <b>Nombre de joueurs :</b> {{ $equipe->number }}<br />
    @foreach ($balls as $equipe)
        <p>
            <b>Nom de l'équipe :</b> {{ $equipe->name }}<br />
            <b>Année de création :</b> {{ $equipe->year }}<br />
            <b>Nombre de joueurs :</b> {{ $equipe->number }}<br />

            <a href="{{ route('equipes.show', $equipe->id) }}">
                Déequipes
            </a> |
            <a href="{{ route('equipes.edit', $equipe->id) }}">
                Modifier
            </a> |
            <form action="{{ route('equipes.destroy',$equipe->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce match ? Cette action sera irréversible !')">
                @csrf

                @method('DELETE')
                <button type="submit">
                    Supprimer
                </button>
            </form>
        </p>
    @endforeach
@endsection