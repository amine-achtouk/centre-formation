@extends('layouts.app')

@section('content')
<h1>Nouvelle filière</h1>

<form method="POST" action="{{ route('filieres.store') }}">
    @csrf
    <div class="mb-3">
        <label for="code" class="form-label">Code</label>
        <input id="code" name="code" value="{{ old('code') }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input id="nom" name="nom" value="{{ old('nom') }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description"
                  class="form-control">{{ old('description') }}</textarea>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
</form>

@endsection