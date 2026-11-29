
@extends('layouts.admin')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Gestion des types de chambres</h1>
        <p>Consultez et gérez les types de chambres.</p>
    </div>

    <a href="{{ route('admin.room-types.create') }}" class="admin-btn">
        + Ajouter un type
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
                <th>Type</th>
                <th>Hôtel</th>
                <th>Capacité</th>
                <th>Prix / nuit</th>
                <th>Chambres</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($roomTypes as $roomType)
                <tr>
                    <td>{{ $roomType->name }}</td>
                    <td>{{ $roomType->hotel->name }}</td>
                    <td>{{ $roomType->capacity }} personne(s)</td>
                    <td>{{ number_format($roomType->price_per_night, 2) }} DT</td>
                    <td>{{ $roomType->rooms_count }}</td>
                    <td class="table-actions">
                        <a href="{{ route('admin.room-types.edit', $roomType) }}"
                           class="edit-btn">Modifier</a>

                        <form action="{{ route('admin.room-types.destroy', $roomType) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer ce type de chambre ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun type de chambre trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $roomTypes->links('pagination::default') }}
</div>
@endsection
