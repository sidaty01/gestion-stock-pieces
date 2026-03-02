<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-people"></i> {{ __('Gestion des Utilisateurs') }}
        </h2>
    </x-slot>

    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-lg font-medium text-gray-700">Liste des accès</h3>
                <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm">
                    <i class="bi bi-person-plus"></i> Nouvel Utilisateur
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success shadow-sm border-0 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Nom complet</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Changer le rôle</th>
                                <th class="text-center pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="ps-3 fw-bold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge {{ $user->role == 'superieur' ? 'bg-danger' : ($user->role == 'magasinier' ? 'bg-success' : 'bg-info text-dark') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('users.updateRole', $user) }}" method="POST" class="d-flex gap-2">
                                        @csrf @method('PATCH')
                                        <select name="role" class="form-select form-select-sm" style="width: 140px;">
                                            <option value="demandeur" {{ $user->role == 'demandeur' ? 'selected' : '' }}>Demandeur</option>
                                            <option value="magasinier" {{ $user->role == 'magasinier' ? 'selected' : '' }}>Magasinier</option>
                                            <option value="superieur" {{ $user->role == 'superieur' ? 'selected' : '' }}>Supérieur</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-dark">Mettre à jour</button>
                                    </form>
                                </td>
                                <td class="text-center pe-3">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Moi-même</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>