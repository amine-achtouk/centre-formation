@extends('layouts.app')

@section('content')
<h1>Nouvelle Stagiaire</h1>

<form method="POST" action="{{ route('stagiaires.store') }}">
    @csrf

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input id="nom" name="nom" value="{{ old('nom') }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="prenom" class="form-label">Prenom</label>
        <input id="prenom" name="prenom" value="{{ old('prenom') }}"
               class="form-control @error('prenom') is-invalid @enderror">
        @error('prenom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

   <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="date_naissance" class="form-label">Date Naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}"
               class="form-control @error('date_naissance') is-invalid @enderror">
        @error('date_naissance')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>


    <div class="mb-3">
    <label for="photo" class="form-label">Photo</label>
    <input type="file" id="photo" name="photo"
           class="form-control @error('photo') is-invalid @enderror">
    @error('photo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


    <button class="btn btn-primary">Enregistrer</button>
</form>

@endsection