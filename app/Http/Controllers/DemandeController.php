<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Piece; // Correction : Pièce au singulier
use App\Models\Pieces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    // Affiche la liste
    public function index()
    {
        // On récupère les demandes avec les infos de la pièce et de l'utilisateur
        $demandes = Demande::with(['piece', 'user'])->orderBy('created_at', 'desc')->get();
        return view('demandes.index', compact('demandes'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        $pieces = Pieces::where('statut', 'actif')->get(); 
        return view('demandes.create', compact('pieces'));
    }

    // Enregistre la demande
    public function store(Request $request)
    {
        $request->validate([
            'piece_id' => 'required|exists:pieces,id',
            'quantite_demandee' => 'required|integer|min:1',
            'motif_utilisation' => 'nullable|string'
        ]);

        // On crée la demande en liant l'utilisateur connecté automatiquement
        Demande::create([
            'user_id' => Auth::id(),
            'piece_id' => $request->piece_id,
            'quantite_demandee' => $request->quantite_demandee,
            'motif_utilisation' => $request->motif_utilisation,
            'statut' => 'en_attente',
        ]);

        return redirect()->route('demandes.index')->with('success', 'Demande envoyée avec succès !');
    }

    // Détails d'une demande
    public function show($id)
    {
        $demande = Demande::with(['piece', 'user'])->findOrFail($id);
        return view('demandes.show', compact('demande'));
    }

    // --- LOGIQUE DE VALIDATION (SUPÉRIEUR) ---
    public function valider($id)
    {
        $demande = Demande::findOrFail($id);
        
        $demande->update([
            'statut' => 'validee',
            'date_signature_superieur' => now()
        ]);

        return back()->with('success', 'La demande a été validée avec succès.');
    }

    // --- LOGIQUE DE LIVRAISON (MAGASINIER) ---
    public function livrer(Request $request, $id)
    {
        $demande = Demande::findOrFail($id);
        $piece = $demande->piece;

        // Vérifications de sécurité
        if ($demande->statut !== 'validee') {
            return back()->with('error', 'Cette demande n\'a pas encore été validée.');
        }

        if ($piece->quantite_stock < $demande->quantite_demandee) {
            return back()->with('error', 'Stock insuffisant pour effectuer cette livraison.');
        }

        // Transaction SQL pour garantir que le stock et le statut sont mis à jour ensemble
        DB::transaction(function () use ($demande, $piece) {
            // 1. Diminuer le stock
            $piece->decrement('quantite_stock', $demande->quantite_demandee);

            // 2. Marquer comme livré
            $demande->update([
                'statut' => 'livree',
                'livreur_nom' => Auth::user()->name, // Le magasinier connecté est le livreur
                'date_livraison' => now()
            ]);
        });

        return back()->with('success', 'Livraison confirmée et stock mis à jour.');
    }

    // Suppression
    public function destroy($id)
    {
        $demande = Demande::findOrFail($id);
        
        if ($demande->statut === 'livree') {
            return back()->with('error', 'Impossible de supprimer une archive de livraison.');
        }

        $demande->delete();
        return redirect()->route('demandes.index')->with('success', 'Demande annulée.');
    }
}