@extends('layouts.app')

@section('title', 'Nouvelle inscription')

@section('content')
<h1>Nouvelle inscription</h1>

<form method="POST" action="{{ route('inscriptions.store') }}">
    @csrf

    <div class="mb-3">
        <label for="stagiaire_id" class="form-label">Stagiaire</label>
        <select id="stagiaire_id" name="stagiaire_id"
                class="form-select @error('stagiaire_id') is-invalid @enderror">
            <option value="">-- Choisir --</option>
            @foreach ($stagiaires as $s)
                <option value="{{ $s->id }}" @selected(old('stagiaire_id') == $s->id)>
                    {{ $s->nom }} {{ $s->prenom }}
                </option>
            @endforeach
        </select>
        @error('stagiaire_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="filiere_id" class="form-label">Filière</label>
        <select id="filiere_id" name="filiere_id"
                class="form-select @error('filiere_id') is-invalid @enderror">
            <option value="">-- Choisir --</option>
            @foreach ($filieres as $f)
                <option value="{{ $f->id }}" @selected(old('filiere_id') == $f->id)>
                    {{ $f->nom }}
                </option>
            @endforeach
        </select>
        @error('filiere_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="date_inscription" class="form-label">Date d'inscription</label>
        <input type="date" id="date_inscription" name="date_inscription"
               value="{{ old('date_inscription') }}"
               class="form-control @error('date_inscription') is-invalid @enderror">
        @error('date_inscription')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="annee_scolaire" class="form-label">Année scolaire</label>
        <input id="annee_scolaire" name="annee_scolaire" placeholder="2026/2027"
               value="{{ old('annee_scolaire') }}"
               class="form-control @error('annee_scolaire') is-invalid @enderror">
        @error('annee_scolaire')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select id="statut" name="statut" class="form-select">
            <option value="active" @selected(old('statut') == 'active')>Active</option>
            <option value="terminee" @selected(old('statut') == 'terminee')>Terminée</option>
            <option value="abandonnee" @selected(old('statut') == 'abandonnee')>Abandonnée</option>
        </select>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Retour</a>
</form>
@endsection