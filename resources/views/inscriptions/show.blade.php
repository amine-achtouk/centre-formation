@extends('layouts.app')

@section('title', 'Détail inscription')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détail inscription #{{ $inscription->id }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('inscriptions.edit', $inscription) }}" class="btn btn-primary">Modifier</a>
        <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<table class="table table-bordered">
    <tbody>
        <tr>
            <th>Stagiaire</th>
            <td>{{ $inscription->stagiaire->nom }} {{ $inscription->stagiaire->prenom }}</td>
        </tr>
        <tr>
            <th>Filière</th>
            <td>{{ $inscription->filiere->nom }}</td>
        </tr>
        <tr>
            <th>Date d'inscription</th>
            <td>{{ $inscription->date_inscription }}</td>
        </tr>
        <tr>
            <th>Année scolaire</th>
            <td>{{ $inscription->annee_scolaire }}</td>
        </tr>
        <tr>
            <th>Statut</th>
            <td>{{ $inscription->statut }}</td>
        </tr>
    </tbody>
</table>

<form method="POST" action="{{ route('inscriptions.destroy', $inscription) }}">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Supprimer</button>
</form>
@endsection