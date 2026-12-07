@extends('layouts.app')

@section('title', 'Détail Stagiaires')

@section('content')
    <h1>Stagiaire : {{ $stagiaire->nom }}</h1>
    <h3>{{ $stagiaire->prenom }}</h3>
    <p>Email : {{ $stagiaire->email }}</p>
    @if ($stagiaire->photo)
    <img src="{{ asset('storage/' . $stagiaire->photo) }}"
         alt="Photo de {{ $stagiaire->prenom }}" width="120">
    @endif

    <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Retour</a>
@endsection