<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Pièce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <script>
    document.querySelector('input[name="photo"]').onchange = evt => {
        const [file] = evt.target.files
        if (file) {
            // On remplace l'icône de caméra par l'image sélectionnée
            const preview = document.querySelector('.bi-camera').parentElement;
            preview.innerHTML = `<img src="${URL.createObjectURL(file)}" style="width: 100%; height: 100%; object-fit: cover;" class="rounded">`;
        }
    }
</script>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0">
                <div class="card-header bg-success py-3 text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Ajouter une Nouvelle Pièce</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('pieces.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <h5 class="text-primary border-bottom pb-2 mb-3">Visuel & Identification</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4 text-center border-end">
                                <label class="form-label fw-bold">Photo de la pièce</label>
                                <div class="mb-2 bg-light rounded d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; border: 2px dashed #ccc;">
                                    <i class="bi bi-camera text-muted" style="font-size: 2.5rem;"></i>
                                </div>
                                <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Nom de la pièce</label>
                                        <input type="text" name="nom" class="form-control" placeholder="ex: Filtre à huile" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Code interne unique</label>
                                        <input type="text" name="code_interne" class="form-control" placeholder="ex: FILT-001" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Numéro série / Réf Fabricant</label>
                                        <input type="text" name="numero_serie_fabricant" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mb-3">Catégorisation & Prix</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Catégorie</label>
                                <input type="text" name="categorie" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Type</label>
                                <input type="text" name="type" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Marque</label>
                                <input type="text" name="marque" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Prix d'achat (Fcfa)</label>
                                <input type="number" step="0.01" name="prix" class="form-control">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Fournisseur</label>
                                <input type="text" name="fournisseur" class="form-control">
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mb-3">Stock & Emplacement</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Stock Initial</label>
                                <input type="number" name="quantite_stock" class="form-control" value="0" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Seuil d'alerte</label>
                                <input type="number" name="seuil_minimum" class="form-control" value="5" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Magasin</label>
                                <input type="text" name="magasin" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Allée / Étagère</label>
                                <input type="text" name="allee" class="form-control" placeholder="Allée">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description technique</label>
                            <textarea name="description_technique" class="form-control" rows="3" placeholder="Spécifications, dimensions, compatibilité..."></textarea>
                        </div>

                        <div class="mt-4 border-top pt-3 d-flex justify-content-end">
                            <a href="{{ route('pieces.index') }}" class="btn btn-secondary me-2">Annuler</a>
                            <button type="submit" class="btn btn-success px-5 shadow-sm fw-bold">
                                <i class="bi bi-check-lg me-1"></i> Créer la pièce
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