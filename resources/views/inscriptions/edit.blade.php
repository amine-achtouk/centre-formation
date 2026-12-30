@extends('layouts.app')

@section('title', 'Modifier inscription')

@section('content')
<h1>Modifier inscription</h1>

<form method="POST" action="{{ route('inscriptions.update', $inscription) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="stagiaire_id" class="form-label">Stagiaire</label>
        <select id="stagiaire_id" name="stagiaire_id"
                class="form-select @error('stagiaire_id') is-invalid @enderror">
            <option value="">-- Choisir --</option>
            @foreach ($stagiaires as $s)
                <option value="{{ $s->id }}" @selected(old('stagiaire_id', $inscription->stagiaire_id) == $s->id)>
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
                <option value="{{ $f->id }}" @selected(old('filiere_id', $inscription->filiere_id) == $f->id)>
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
               value="{{ old('date_inscription', $inscription->date_inscription) }}"
               class="form-control @error('date_inscription') is-invalid @enderror">
        @error('date_inscription')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="annee_scolaire" class="form-label">Année scolaire</label>
        <input id="annee_scolaire" name="annee_scolaire" placeholder="2026/2027"
               value="{{ old('annee_scolaire', $inscription->annee_scolaire) }}"
               class="form-control @error('annee_scolaire') is-invalid @enderror">
        @error('annee_scolaire')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select id="statut" name="statut"
                class="form-select @error('statut') is-invalid @enderror">
            <option value="active" @selected(old('statut', $inscription->statut) == 'active')>Active</option>
            <option value="terminee" @selected(old('statut', $inscription->statut) == 'terminee')>Terminée</option>
            <option value="abandonnee" @selected(old('statut', $inscription->statut) == 'abandonnee')>Abandonnée</option>
        </select>
        @error('statut')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Retour</a>
</form>
@endsection