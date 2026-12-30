@extends('layouts.app')

@section('title', 'Inscriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Inscriptions</h1>
    <a href="{{ route('inscriptions.create') }}" class="btn btn-primary text-nowrap">Nouvelle inscription</a>
</div>

<table class="table align-middle">
    <thead>
        <tr>
            <th>Stagiaire</th>
            <th>Filière</th>
            <th>Année</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($inscriptions as $inscription)
        <tr>
            <td>{{ $inscription->stagiaire->nom }} {{ $inscription->stagiaire->prenom }}</td>
            <td>{{ $inscription->filiere->nom }}</td>
            <td>{{ $inscription->annee_scolaire }}</td>
            <td>{{ $inscription->statut }}</td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('inscriptions.show', $inscription) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
                    <a href="{{ route('inscriptions.edit', $inscription) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form method="POST" action="{{ route('inscriptions.destroy', $inscription) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Aucune inscription.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $inscriptions->links() }}
@endsection