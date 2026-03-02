<?php

namespace App\Http\Controllers;

use App\Models\Pieces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PieceController extends Controller
{
    /**
     * Affiche la liste des pièces avec option de recherche et pagination.
     */
    public function index(Request $request)
    {
        // Récupération du mot-clé de recherche
        $search = $request->input('search');

        // Requête avec filtre si une recherche est lancée
        $pieces = Pieces::when($search, function ($query, $search) {
            return $query->where('nom', 'like', "%{$search}%")
                         ->orWhere('code_interne', 'like', "%{$search}%")
                         ->orWhere('categorie', 'like', "%{$search}%")
                         ->orWhere('marque', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10); // Pagination pour gérer les gros volumes

        return view('pages.pieces.index', compact('pieces'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return view('pages.pieces.create');
    }

    /**
     * Enregistre une nouvelle pièce avec sa photo.
     */
   public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'code_interne' => 'required|unique:pieces,code_interne',
        'categorie' => 'required',
        'type' => 'required',
        'marque' => 'required',
        'quantite_stock' => 'required|integer',
        'prix' => 'nullable|numeric', // Validation pour le prix
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // On récupère TOUTES les données du formulaire
    $data = $request->all();

    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('pieces', 'public');
        $data['photo'] = $path;
    }

    // Important: La date_ajout est gérée par la migration ou on peut la forcer ici
    $data['date_ajout'] = now();

    \App\Models\Pieces::create($data);

    return redirect()->route('pieces.index')->with('success', 'La pièce a été ajoutée avec succès !');
}
    /**
     * Affiche les détails d'une pièce.
     */
    public function show(string $id)
    {
        $piece = Pieces::findOrFail($id);
        return view('pages.pieces.show', compact('piece'));
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(string $id)
    {
        $piece = Pieces::findOrFail($id);
        return view('pages.pieces.edit', compact('piece'));
    }

    /**
     * Met à jour la pièce et gère le remplacement de la photo.
     */
    public function update(Request $request, string $id)
    {
        $piece = Pieces::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'code_interne' => 'required|unique:pieces,code_interne,' . $id, 
            'quantite_stock' => 'required|integer',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne image physiquement
            if ($piece->photo) {
                Storage::disk('public')->delete($piece->photo);
            }
            $path = $request->file('photo')->store('pieces', 'public');
            $data['photo'] = $path;
        }

        $piece->update($data);

        return redirect()->route('pieces.index')->with('success', 'La pièce a été modifiée avec succès !');
    }

    /**
     * Supprime la pièce et son fichier image associé.
     */
    public function destroy(string $id)
    {
        $piece = Pieces::findOrFail($id);

        if ($piece->photo) {
            Storage::disk('public')->delete($piece->photo);
        }

        $piece->delete();

        return redirect()->route('pieces.index')->with('success', 'Pièce supprimée avec succès.');
    }
}