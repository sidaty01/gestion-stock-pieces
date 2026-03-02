<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-clipboard-check"></i> {{ __('Suivi des Demandes') }}
        </h2>
    </x-slot>

    {{-- Import Bootstrap & Icons pour tes composants --}}
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-lg font-medium text-gray-600">Liste des bons de sortie</h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('pieces.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Retour Inventaire
                    </a>
                    
                    @if(auth()->user()->role === 'demandeur')
                    <a href="{{ route('demandes.create') }}" class="btn btn-primary btn-sm shadow-sm">
                        <i class="bi bi-plus-circle"></i> Nouvelle Demande
                    </a>
                    @endif
                </div>
            </div>

            {{-- Alertes --}}
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Date</th>
                                <th>Pièce</th>
                                <th>Qté</th>
                                <th>Demandeur</th>
                                <th>Statut</th>
                                <th class="text-center pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($demandes as $demande)
                            <tr>
                                <td class="ps-3">{{ $demande->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $demande->piece->nom ?? 'Pièce supprimée' }}</div>
                                    <small class="text-muted">{{ $demande->piece->code_interne ?? '' }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $demande->quantite_demandee }}</span></td>
                                <td>{{ $demande->demandeur_nom }}</td>
                                <td>
                                    {{-- Ton partial de badge --}}
                                    @include('pages.demandes.partials.badge-statut')
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('demandes.show', $demande->id) }}" class="btn btn-sm btn-info text-white" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if(auth()->user()->role === 'demandeur' && $demande->statut == 'en_attente')
                                            <a href="{{ route('demandes.edit', $demande->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('demandes.destroy', $demande->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endif

                                        @if(auth()->user()->role === 'superieur' && $demande->statut == 'en_attente')
                                            <form action="{{ route('demandes.valider', $demande->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-primary">Signer</button>
                                            </form>
                                        @endif

                                        @if(auth()->user()->role === 'magasinier' && $demande->statut == 'validee')
                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalLivrer{{ $demande->id }}">
                                                Livrer
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Livraison (Magasinier) --}}
                            @if(auth()->user()->role === 'magasinier' && $demande->statut == 'validee')
                            <div class="modal fade" id="modalLivrer{{ $demande->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('demandes.livrer', $demande->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Bon de Sortie #{{ $demande->id }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Confirmer la sortie de : <strong>{{ $demande->piece->nom }}</strong></p>
                                                <div class="mb-3">
                                                    <label class="form-label font-bold">Nom du réceptionnaire</label>
                                                    <input type="text" name="livreur_nom" class="form-control" required placeholder="Ex: Jean Tech">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-success">Valider la livraison</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif

                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Aucune demande en cours.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>