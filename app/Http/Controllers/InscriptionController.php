<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Http\Request;
use App\Models\Filiere;
use App\Models\Stagiaire;
use Illuminate\Validation\Rule;

class InscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inscriptions = Inscription::with(['stagiaire', 'filiere'])
            ->latest()
            ->paginate(10);

        return view('inscriptions.index', compact('inscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stagiaires = Stagiaire::orderBy('nom')->get();
        $filieres   = Filiere::orderBy('nom')->get();

        return view('inscriptions.create', compact('stagiaires', 'filieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stagiaire_id'     => ['required', 'exists:stagiaires,id'],
            'filiere_id'       => [
                'required', 'exists:filieres,id',

                Rule::unique('inscriptions')->where(fn ($q) => $q
                    ->where('stagiaire_id', $request->stagiaire_id)
                    ->where('annee_scolaire', $request->annee_scolaire)),
            ],
            'date_inscription' => ['required', 'date'],
            'annee_scolaire'   => ['required', 'string', 'max:9'],
            'statut'           => ['required', 'string', 'max:30'],
        ]);

        Inscription::create($validated);

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inscription $inscription)
    {
        $inscription->load(['stagiaire', 'filiere']);

        return view('inscriptions.show', compact('inscription'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscription $inscription)
    {
        $stagiaires = Stagiaire::orderBy('nom')->get();
        $filieres = Filiere::orderBy('nom')->get();

        return view('inscriptions.edit', compact('inscription', 'stagiaires', 'filieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscription $inscription)
    {
        $validated = $request->validate([
            'stagiaire_id'     => ['required', 'exists:stagiaires,id'],
            'filiere_id'       => [
                'required',
                'exists:filieres,id',
                Rule::unique('inscriptions')
                    ->ignore($inscription->id)
                    ->where(fn ($q) => $q
                        ->where('stagiaire_id', $request->stagiaire_id)
                        ->where('annee_scolaire', $request->annee_scolaire)),
            ],
            'date_inscription' => ['required', 'date'],
            'annee_scolaire'   => ['required', 'string', 'max:9'],
            'statut'           => ['required', 'string', 'max:30'],
        ]);

        $inscription->update($validated);

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription supprimée.');
    }
}
