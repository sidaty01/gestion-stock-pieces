<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la Pièce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0">
                <div class="card-header bg-warning py-3">
                    <h4 class="mb-0 text-dark"><i class="bi bi-pencil-square me-2"></i>Modifier la Pièce : <strong>{{ $piece->nom }}</strong></h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('pieces.update', $piece->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 

                        <h5 class="text-primary border-bottom pb-2 mb-3">Visuel de la pièce</h5>
                        <div class="row align-items-center mb-4 bg-white p-3 rounded border">
                            <div class="col-md-3 text-center">
                                <label class="form-label d-block fw-bold">Photo actuelle</label>
                                @if($piece->photo)
                                    <img src="{{ asset('storage/' . $piece->photo) }}" 
                                         class="img-thumbnail shadow-sm" 
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Remplacer la photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                                <small class="text-muted italic">Laissez vide pour conserver l'image actuelle.</small>
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mb-3">Informations Générales</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom de la pièce</label>
                                <input type="text" name="nom" class="form-control" value="{{ $piece->nom }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Code interne unique</label>
                                <input type="text" name="code_interne" class="form-control" value="{{ $piece->code_interne }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Catégorie</label>
                                <input type="text" name="categorie" class="form-control" value="{{ $piece->categorie }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Type</label>
                                <input type="text" name="type" class="form-control" value="{{ $piece->type }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Marque</label>
                                <input type="text" name="marque" class="form-control" value="{{ $piece->marque }}" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Prix (Fcfa)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="prix" class="form-control" value="{{ $piece->prix }}">
                                    <span class="input-group-text">Fcfa</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Fournisseur</label>
                                <input type="text" name="fournisseur" class="form-control" value="{{ $piece->fournisseur }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Numéro de série / Réf Fabricant</label>
                                <input type="text" name="numero_serie_fabricant" class="form-control" value="{{ $piece->numero_serie_fabricant }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Statut</label>
                                <select name="statut" class="form-select border-primary shadow-sm">
                                    <option value="actif" {{ $piece->statut == 'actif' ? 'selected' : '' }}>🟢 Actif</option>
                                    <option value="obsolete" {{ $piece->statut == 'obsolete' ? 'selected' : '' }}>🔴 Obsolète</option>
                                </select>
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mb-3">Stock & Emplacement</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Quantité en stock</label>
                                <input type="number" name="quantite_stock" class="form-control" value="{{ $piece->quantite_stock }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Seuil minimum</label>
                                <input type="number" name="seuil_minimum" class="form-control" value="{{ $piece->seuil_minimum }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Magasin</label>
                                <input type="text" name="magasin" class="form-control" value="{{ $piece->magasin }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Allée</label>
                                <input type="text" name="allee" class="form-control" value="{{ $piece->allee }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Étagère / Niveau</label>
                                <div class="input-group">
                                    <input type="text" name="etagere" class="form-control" placeholder="Étagère" value="{{ $piece->etagere }}">
                                    <input type="text" name="niveau" class="form-control" placeholder="Niveau" value="{{ $piece->niveau }}">
                                </div>
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mb-3">Détails</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Description technique</label>
                                <textarea name="description_technique" class="form-control" rows="3">{{ $piece->description_technique }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3 d-flex justify-content-end">
                            <a href="{{ route('pieces.index') }}" class="btn btn-secondary me-2">Annuler</a>
                            <button type="submit" class="btn btn-warning px-5 shadow-sm fw-bold">
                                <i class="bi bi-save me-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>