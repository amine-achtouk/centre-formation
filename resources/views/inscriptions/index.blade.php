@extends('layouts.app')

@section('title', 'Inscriptions')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Inscriptions</h1>
    <a href="{{ route('inscriptions.create') }}" class="btn btn-primary">Nouvelle inscription</a>
</div>

<table class="table">
    <thead>
        <tr><th>Stagiaire</th><th>Filière</th><th>Année</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
    @forelse ($inscriptions as $inscription)
        <tr>
            <td>{{ $inscription->stagiaire->nom }} {{ $inscription->stagiaire->prenom }}</td>
            <td>{{ $inscription->filiere->nom }}</td>
            <td>{{ $inscription->annee_scolaire }}</td>
            <td>{{ $inscription->statut }}</td>
            <td>
                <form method="POST" action="{{ route('inscriptions.destroy', $inscription) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Aucune inscription.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $inscriptions->links() }}
@endsection