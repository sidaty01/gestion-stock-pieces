<x-app-layout>
    {{-- On définit le titre de la page pour le layout --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-file-earmark-plus"></i> {{ __('Nouvelle Demande de Pièce') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Ton formulaire dans une carte propre --}}
            <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Remplir les informations</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('demandes.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pièce à demander</label>
                            <select name="piece_id" class="form-select border-gray-300 focus:border-primary focus:ring-primary shadow-sm" required>
                                <option value="" selected disabled>Choisir une pièce...</option>
                                @foreach($pieces as $piece)
                                    <option value="{{ $piece->id }}">
                                        {{ $piece->nom }} (Stock actuel : {{ $piece->quantite_stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Quantité demandée</label>
                            <input type="number" name="quantite_demandee" class="form-control border-gray-300 shadow-sm" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Motif d'utilisation</label>
                            <textarea name="motif_utilisation" class="form-control border-gray-300 shadow-sm" rows="3" placeholder="Ex: Réparation machine X, Maintenance préventive..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between pt-3 border-top">
                            <a href="{{ route('demandes.index') }}" class="btn btn-light border text-secondary shadow-sm">
                                <i class="bi bi-x"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow">
                                <i class="bi bi-send-fill me-1"></i> Envoyer la demande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>