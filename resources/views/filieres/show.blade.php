@extends('layouts.app')

@section('title', 'Détail filière')

@section('content')
    <h1>Filière : {{ $filiere->code }}</h1>
    <h3>{{ $filiere->nom }}</h3>
    <p>Description : {{ $filiere->description }}</p>

    <p>Nombre d'inscriptions : {{ $filiere->inscriptions->count() }}</p>

    <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Retour</a>
@endsection