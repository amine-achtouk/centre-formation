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

    <h4 class="mt-4">Historique des inscriptions</h4>
<ul>
    @forelse ($stagiaire->inscriptions as $inscription)
        <li>
            {{ $inscription->filiere->nom }}
            - {{ $inscription->annee_scolaire }}
            ({{ $inscription->statut }})
            @if ($inscription->date_inscription)
            ({{ $inscription->date_inscription }})
        @endif
        </li>
    @empty
        <li>Aucune inscription.</li>
    @endforelse
</ul>


    <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Retour</a>
@endsection