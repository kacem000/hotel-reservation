
@extends('layouts.admin')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Gestion des chambres</h1>
        <p>Consultez et gérez les chambres des hôtels.</p>
    </div>

    <a href="{{ route('admin.rooms.create') }}" class="admin-btn">
        + Ajouter une chambre
    </a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Hôtel</th>
                <th>Type</th>
                <th>Étage</th>
                <th>Capacité</th>
                <th>Prix / nuit</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rooms as $room)
                <tr>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->roomType->hotel->name }}</td>
                    <td>{{ $room->roomType->name }}</td>
                    <td>{{ $room->floor ?? '-' }}</td>
                    <td>{{ $room->roomType->capacity }} personne(s)</td>
                    <td>{{ number_format($room->roomType->price_per_night, 2) }} DT</td>
                    <td>
                        @if($room->status === 'active')
                            <span class="room-status active">Active</span>
                        @else
                            <span class="room-status maintenance">Maintenance</span>
                        @endif
                    </td>
                    <td class="table-actions">
                        <a href="{{ route('admin.rooms.edit', $room) }}"
                           class="edit-btn">Modifier</a>

                        <form action="{{ route('admin.rooms.destroy', $room) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette chambre ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Aucune chambre trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $rooms->links('pagination::default') }}
</div>
@endsection
