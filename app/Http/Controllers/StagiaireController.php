<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;


class StagiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stagiaires = Stagiaire::orderBy('nom')->paginate(10);
        return view('stagiaires.index', compact('stagiaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stagiaires.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:150', 'unique:stagiaires,email'],
            'date_naissance' => ['nullable', 'date'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

        ]);

        if ($request->hasFile('photo')) {
        $validated['photo'] = $request->file('photo')->store('stagiaires', 'public');
        }


        Stagiaire::create($validated);

        return redirect()->route('stagiaires.index')
            ->with('success', 'Stagiaire cree avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stagiaire $stagiaire)
    {
        $stagiaire->load([
            'inscriptions' => fn ($query) => $query->latest('date_inscription'),
            'inscriptions.filiere',
        ]);

        return view('stagiaires.show', compact('stagiaire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stagiaire $stagiaire)
    {
        return view('stagiaires.edit', compact('stagiaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stagiaire $stagiaire)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:150', Rule::unique('stagiaires', 'email')->ignore($stagiaire->id)],
            'date_naissance' => ['nullable', 'date'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

        ]);

        if ($request->hasFile('photo')) {
        if ($stagiaire->photo) {
        Storage::disk('public')->delete($stagiaire->photo);
        }
        $validated['photo'] = $request->file('photo')->store('stagiaires', 'public');
}

        $stagiaire->update($validated);

        return redirect()->route('stagiaires.index')
            ->with('success', 'Stagiaire modifiee');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stagiaire $stagiaire)
    {
        $stagiaire->delete();

        return redirect()->route('stagiaires.index')
            ->with('success', 'Stagiaire supprime.');
    }
}
