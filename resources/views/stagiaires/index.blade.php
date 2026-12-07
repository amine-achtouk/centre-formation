@extends('layouts.app')

@section('title', 'Stagiaires')
@section('content')

 <div class="d-flex justify-content-between mb-3">
        <h1>Stagiaires</h1>
        <a href="{{ route('stagiaires.create') }}" class="btn btn-primary">Nouvelle Stagiaire</a>
    </div>

    <table class="table">
        <thead>
            <tr><th>Nom</th><th>Prenom</th><th>Email</th><th>Date Naissance</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse ($stagiaires as $stagiaire)
            <tr>
                <td>{{ $stagiaire->nom }}</td>
                <td>{{ $stagiaire->prenom }}</td>
                <td>{{ $stagiaire->email }}</td>
                <td>{{ $stagiaire->date_naissance }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('stagiaires.show', $stagiaire) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('stagiaires.edit', $stagiaire) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form method="POST" action="{{ route('stagiaires.destroy', $stagiaire) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Aucune Stagiaire.</td></tr>
        @endforelse
        </tbody>
    </table>

@endsection