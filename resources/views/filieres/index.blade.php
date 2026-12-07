@extends('layouts.app')

@section('title', 'Filières')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Filières</h1>
        <a href="{{ route('filieres.create') }}" class="btn btn-primary">Nouvelle filière</a>
    </div>

    <table class="table">
        <thead>
            <tr><th>Code</th><th>Nom</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse ($filieres as $filiere)
            <tr>
                <td>{{ $filiere->code }}</td>
                <td>{{ $filiere->nom }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('filieres.show', $filiere) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('filieres.edit', $filiere) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form method="POST" action="{{ route('filieres.destroy', $filiere) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Aucune filière.</td></tr>
        @endforelse
        </tbody>
    </table>

@endsection