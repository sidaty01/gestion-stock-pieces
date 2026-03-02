<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Pièce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('pieces.index') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Retour à l'inventaire
        </a>
        <a href="{{ route('pieces.edit', $piece->id) }}" class="btn btn-warning shadow-sm">
            <i class="bi bi-pencil"></i> Modifier cette pièce
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center p-0">
                    @if($piece->photo)
                        <img src="{{ asset('storage/' . $piece->photo) }}" 
                             alt="{{ $piece->nom }}" 
                             class="img-fluid rounded-top w-100" 
                             style="max-height: 400px; object-fit: cover;">
                    @else
                        <div class="bg-dark text-white py-5 rounded-top">
                            <i class="bi bi-image" style="font-size: 5rem;"></i>
                            <p>Aucune photo disponible</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white py-3 border-0 text-center">
                    <h4 class="fw-bold text-primary mb-0">{{ $piece->nom }}</h4>
                    <span class="badge bg-light text-dark border mt-2">Code : {{ $piece->code_interne }}</span>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-box-seam me-2"></i> État du Stock
                </div>
                <div class="card-body text-center">
                    <h1 class="display-4 fw-bold {{ $piece->quantite_stock <= $piece->seuil_minimum ? 'text-danger' : 'text-success' }}">
                        {{ $piece->quantite_stock }}
                    </h1>
                    <p class="text-muted small mb-0">Seuil d'alerte : {{ $piece->seuil_minimum }}</p>
                    @if($piece->quantite_stock <= $piece->seuil_minimum)
                        <div class="alert alert-danger mt-2 py-1 small">Stock critique !</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-body p-4">
                    <h5 class="text-primary border-bottom pb-2 mb-4"><i class="bi bi-info-circle me-2"></i>Caractéristiques Techniques</h5>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small uppercase fw-bold">Catégorie</p>
                            <p class="h6 mb-3">{{ $piece->categorie }}</p>

                            <p class="mb-1 text-muted small uppercase fw-bold">Type</p>
                            <p class="h6 mb-3">{{ $piece->type }}</p>

                            <p class="mb-1 text-muted small uppercase fw-bold">Marque</p>
                            <p class="h6 mb-3">{{ $piece->marque }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small uppercase fw-bold">Fournisseur</p>
                            <p class="h6 mb-3">{{ $piece->fournisseur ?? 'Non spécifié' }}</p>

                            <p class="mb-1 text-muted small uppercase fw-bold">Référence Fabricant</p>
                            <p class="h6 mb-3">{{ $piece->numero_serie_fabricant ?? 'N/A' }}</p>

                            <p class="mb-1 text-muted small uppercase fw-bold">Prix unitaire</p>
                            <p class="h6 mb-3 text-success fw-bold">{{ number_format($piece->prix, 0, ',', ' ') }} Fcfa</p>
                        </div>
                    </div>

                    <h5 class="text-primary border-bottom pb-2 mt-4 mb-3"><i class="bi bi-geo-alt me-2"></i>Emplacement en Magasin</h5>
                    <div class="bg-light p-3 rounded">
                        <div class="row text-center">
                            <div class="col-3 border-end"><strong>Magasin</strong><br>{{ $piece->magasin ?? '-' }}</div>
                            <div class="col-3 border-end"><strong>Allée</strong><br>{{ $piece->allee ?? '-' }}</div>
                            <div class="col-3 border-end"><strong>Étagère</strong><br>{{ $piece->etagere ?? '-' }}</div>
                            <div class="col-3"><strong>Niveau</strong><br>{{ $piece->niveau ?? '-' }}</div>
                        </div>
                    </div>

                    <h5 class="text-primary border-bottom pb-2 mt-4 mb-3"><i class="bi bi-card-text me-2"></i>Notes & Description</h5>
                    <p class="text-secondary" style="white-space: pre-wrap;">{{ $piece->description_technique ?? 'Aucune description technique ajoutée.' }}</p>
                </div>
                <div class="card-footer bg-light text-end py-2">
                    <small class="text-muted">Ajoutée le : {{ \Carbon\Carbon::parse($piece->date_ajout)->format('d/m/Y') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>