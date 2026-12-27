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

    @section('title', 'Liste des artistes')

    @section('content')
    <h1>Liste des {{ $resource }}</h1>

    <ul>
        <li><a href="{{ route('artist.create') }}">Ajouter</a></li>
    </ul>
    <table>
        <thead>
            <tr>Firstname</tr>
            <tr>Lastname</tr>
        </thead>
        <tbody>
            @foreach ($artists as $artist)
                <tr>
                    <td>{{ $artist->firstname }}</td>
                    <td>
                        <a href="{{ route('artist.show', $artist->id) }}">{{ $artist->lastname }}</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endsection
</body>
</html>