@extends('layouts.admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Gestion des utilisateurs</h1>
        <p>Consultez les clients inscrits sur StayEasy.</p>
    </div>
</div>

{{-- Recherche --}}
<div class="admin-form-container" style="margin-bottom: 25px;">
    <form action="{{ route('admin.users.index') }}" method="GET"
          style="display: flex; gap: 10px;">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Rechercher par nom ou e-mail..."
        >

        <button type="submit" class="admin-btn">
            Rechercher
        </button>

        @if(request('search'))
            <a href="{{ route('admin.users.index') }}" class="admin-btn">
                Réinitialiser
            </a>
        @endif
    </form>
</div>

{{-- Liste des utilisateurs --}}
<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Réservations</th>
                <th>Date d'inscription</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>{{ $user->phone ?? 'Non renseigné' }}</td>

                    <td>{{ $user->reservations_count }}</td>

                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="edit-btn">Détails</a>
                    </td>
                </tr>
            @empty
                <tr>    
                    <td colspan="7" style="text-align: center;">
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="admin-pagination">
    {{ $users->links('pagination::default') }}
</div>

@endsection