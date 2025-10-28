@extends('layout.base')

@section('content')
    <h1>Détails du match</h1>

    <b>Date du match :</b> {{ $ball->date }}<br />
    <b>Heure du match :</b> {{ $ball->time }}<br />
    <b>Équipe 1 :</b> {{ $ball->name }}<br />
    <b>Équipe 2 :</b> {{ $ball->second_name }}<br />
    @foreach ($balls as $ball)
        <p>
            <b>Date du match :</b> {{ $ball->date }}<br />
            <b>Heure du match :</b> {{ $ball->time }}<br />
            <b>Équipe 1 :</b> {{ $ball->name }}<br />
            <b>Équipe 2 :</b> {{ $ball->second_name }}<br />
            {{-- <b> Supprimer le :</b> {{ $product->updated_at }}<br /> --}}

            <a href="{{ route('balls.show', $ball->id) }}">
                Détails
            </a> |
            <a href="{{ route('balls.edit', $ball->id) }}">
                Modifier
            </a> |
            <form action="{{ route('balls.destroy',$ball->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce match ? Cette action sera irréversible !')">
                @csrf

                @method('DELETE')
                <button type="submit">
                    Supprimer
                </button>
            </form>
        </p>
    @endforeach

    <style>
        body {
  font-family: Arial, sans-serif;
  background-color: #f4f6f8;
  color: #333;
  margin: 20px;
  padding: 0;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
  color: #222;
}

div.match {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 1px 5px rgba(0,0,0,0.1);
  padding: 20px;
  margin-bottom: 20px;
}

div.match p {
  margin: 5px 0;
  line-height: 1.4;
}

a {
  color: #007BFF;
  text-decoration: none;
  font-weight: 600;
  margin-right: 12px;
  transition: color 0.3s ease;
}

a:hover {
  color: #0056b3;
  text-decoration: underline;
}

form {
  display: inline;
}

form button {
  background: none;
  border: none;
  color: #dc3545;
  font-weight: 600;
  cursor: pointer;
  padding: 0;
  font-size: 1rem;
  transition: color 0.3s ease;
}

form button:hover {
  color: #a71d2a;
  text-decoration: underline;
}

    </style>
@endsection