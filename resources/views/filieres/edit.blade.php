@extends('layouts.app')

@section('title', 'Modifie filière')

@section('content')
    <form method="POST" action="{{ route('filieres.update', $filiere) }}">
        @csrf
        @method('PUT')


        <div class="mb-3">
        <label for="code" class="form-label">Code</label>
        <input id="code" name="code" value="{{ old('code', $filiere->code) }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input id="nom" name="nom" value="{{ old('nom', $filiere->nom) }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description"
                  class="form-control">{{ old('description', $filiere->description) }}</textarea>
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('filieres.index') }}" class="btn btn-secondary">Retour</a>
    </form>

@endsection