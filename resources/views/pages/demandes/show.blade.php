@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-info text-white d-flex justify-content-between">
        <h5 class="mb-0">Détails de la demande #{{ $demande->id }}</h5>
        <span class="badge bg-light text-dark text-uppercase">{{ $demande->statut }}</span>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted border-bottom pb-2">Informations Pièce</h6>
                <p><strong>Nom :</strong> {{ $demande->piece->nom }}</p>
                <p><strong>Code Interne :</strong> {{ $demande->piece->code_interne }}</p>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted border-bottom pb-2">Détails Demande</h6>
                <p><strong>Demandeur :</strong> {{ $demande->demandeur_nom }}</p>
                <p><strong>Quantité :</strong> {{ $demande->quantite_demandee }}</p>
                <p><strong>Motif :</strong> {{ $demande->motif_utilisation ?? 'Non précisé' }}</p>
            </div>
        </div>
        <div class="bg-light p-3 rounded">
            <h6 class="text-muted border-bottom pb-2">Suivi Logistique</h6>
            <p><i class="bi bi-pen"></i> <strong>Validé le :</strong> {{ $demande->date_signature_superieur ?? 'En attente' }}</p>
            <p><i class="bi bi-truck"></i> <strong>Livreur/Récupérateur :</strong> {{ $demande->livreur_nom ?? 'Non livré' }}</p>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('demandes.index') }}" class="btn btn-secondary btn-sm">Retour</a>
    </div>
</div>
@endsection