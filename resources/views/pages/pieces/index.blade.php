<x-app-layout>
    {{-- On définit le titre dans le slot header du layout --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-gear-wide-connected"></i> {{ __('Gestion des Pièces') }}
        </h2>
    </x-slot>

    {{-- Import direct de Bootstrap pour conserver ton design sans conflit --}}
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #dee2e6; }
            .stock-alerte { background-color: rgba(255, 0, 0, 0.05) !important; }
            /* Correction pour éviter que Tailwind ne cache les boutons Bootstrap */
            .btn { display: inline-flex; align-items: center; }
        </style>
    </head>

    <div class="py-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark mb-0">Inventaire Complet</h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('demandes.index') }}" class="btn btn-primary shadow-sm">
                        <i class="bi bi-file-earmark-text me-1"></i> Demandes
                    </a>
                    <a href="{{ route('pieces.create') }}" class="btn btn-success shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 col-lg-4">
                    <form action="{{ route('pieces.index') }}" method="GET" class="d-flex shadow-sm">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                   placeholder="Nom, code, marque..." 
                                   value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Rechercher</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0"> 
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-3">Photo</th>
                                    <th>Code</th>
                                    <th>Nom & Réf</th>
                                    <th>Catégorie</th>
                                    <th>Marque</th>
                                    <th class="text-center">Stock</th>
                                    <th>Statut</th>
                                    <th class="text-center pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pieces as $piece)
                                <tr class="{{ $piece->quantite_stock <= $piece->seuil_minimum ? 'stock-alerte' : '' }}">
                                    <td class="ps-3">
                                        @if($piece->photo)
                                            <img src="{{ asset('storage/' . $piece->photo) }}" class="img-preview shadow-sm" alt="Photo" onerror="this.src='https://placehold.co/50x50?text=Erreur'">
                                        @else
                                            <div class="bg-light text-muted d-flex align-items-center justify-content-center img-preview">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-secondary text-sm">{{ $piece->code_interne }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $piece->nom }}</div>
                                        <small class="text-muted">{{ $piece->numero_serie_fabricant ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $piece->categorie }}</td>
                                    <td>{{ $piece->marque }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $piece->quantite_stock <= $piece->seuil_minimum ? 'bg-danger' : 'bg-info text-dark' }}">
                                            {{ $piece->quantite_stock }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($piece->statut == 'actif')
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success">Actif</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary">Obsolète</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="btn-group shadow-sm">
                                            <a href="{{ route('pieces.show', $piece->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('pieces.edit', $piece->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('pieces.destroy', $piece->id) }}" method="POST" onsubmit="return confirm('Supprimer ?')" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">Aucune pièce trouvée.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($pieces->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $pieces->appends(['search' => request('search')])->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>