<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @extends('layouts.main')

    @section('title', 'Fiche d\'un artiste')

    @section('content')
    <h1>{{ $artist->firstname }} {{ $artist->lastname }}</h1>
    <div><a href="{{ route('artist.edit', $artist->id) }}">Modifier</a></div>

    <form action="{{ route('artist.delete', $artist->id) }}" method="POST" onsubmit="return confirm('Etes-vous sur de supprimer ?')">
        @csrf
        <input type="hidden" name="_method" value="DELETE">
        <button>Supprimer</button>
    </form>

    <nav><a href="{{  route('artist.index') }}">Retour a l'index</a></nav>
    @endsection
</body>
</html>