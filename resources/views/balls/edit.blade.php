@extends('layout.base')

@section('content')
    <h1>Modifier un match</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif
    <form action="{{ route('balls.update', $ball->id) }}" method="post">
        @csrf

        @method('PUT')
        <label for="date">Date du match :</label>
        <input type="date"  placeholder="Saisir la date du match..." value="{{ old('date') }}" id="date" name="date" />

        <label for="time">Heure du match :</label>
        <input type="time"  placeholder="Saisir l'heure du match..." value="{{ old('time') }}" id="time" name="time" />

        <label for="name">Équipe 1 :</label>
        <input type="name"  placeholder="Saisir le nom de l'équipe..." value="{{ old('naame') }}" id="name" name="name" />
        
        <label for="second_name">Équipe 2 :</label>
        <input type="second_name"  placeholder="Saisir le nom de l'équipe..." value="{{ old('second_name') }}" id="second_name" name="second_name" />

        <button type="submit">
            Mettre à jour
        </button>
    </form>

    <style>

        form {
  max-width: 500px;
  margin: 30px auto;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
  font-family: Arial, sans-serif;
}

form label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
  color: #333;
}

form input[type="date"],
form input[type="time"],
form input[type="text"] {
  width: 100%;
  padding: 8px 10px;
  margin-bottom: 16px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 1rem;
  box-sizing: border-box;
  transition: border-color 0.3s ease;
}

form input[type="date"]:focus,
form input[type="time"]:focus,
form input[type="text"]:focus {
  border-color: #007BFF;
  outline: none;
}

form button {
  background-color: #007BFF;
  color: white;
  font-weight: 700;
  border: none;
  padding: 12px 20px;
  border-radius: 5px;
  cursor: pointer;

    </style>
@endsection