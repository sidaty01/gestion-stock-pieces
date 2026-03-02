@switch($demande->statut)
    @case('en_attente')
        <span class="badge bg-warning text-dark">
            <i class="bi bi-clock-history"></i> En attente
        </span>
        @break

    @case('validee')
        <span class="badge bg-info text-white">
            <i class="bi bi-check-circle"></i> Validée
        </span>
        @break

    @case('livree')
        <span class="badge bg-success text-white">
            <i class="bi bi-box-seam"></i> Livrée
        </span>
        @break

    @default
        <span class="badge bg-secondary">{{ $demande->statut }}</span>
@endswitch