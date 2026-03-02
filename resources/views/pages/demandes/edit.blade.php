@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Modifier la demande #{{ $demande->id }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('demandes.update', $demande->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite_demandee" class="form-control" value="{{ $demande->quantite_demandee }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Motif</label>
                <textarea name="motif_utilisation" class="form-control" rows="3">{{ $demande->motif_utilisation }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning">Enregistrer les modifications</button>
        </form>
    </div>
</div>
@endsection