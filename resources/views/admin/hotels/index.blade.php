
@extends('layouts.admin')

@section('title', 'Gestion des hôtels - StayEasy')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Gestion des hôtels</h1>
        <p>Consultez et gérez les hôtels de StayEasy.</p>
    </div>

    <a href="{{ route('admin.hotels.create') }}" class="admin-btn">
        + Ajouter un hôtel
    </a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Ville</th>
                <th>Étoiles</th>
                <th>Types de chambres</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($hotels as $hotel)
                <tr>
                    <td>
                        @if ($hotel->image)
                            <img
                                src="{{ asset('storage/' . $hotel->image) }}"
                                alt="{{ $hotel->name }}"
                                class="table-hotel-image"
                            >
                        @else
                            <span>Pas d'image</span>
                        @endif
                    </td>

                    <td>{{ $hotel->name }}</td>
                    <td>{{ $hotel->city }}</td>
                    <td>{{ $hotel->stars }} ★</td>
                    <td>{{ $hotel->room_types_count }}</td>

                    <td class="table-actions">
                        <a href="{{ route('admin.hotels.edit', $hotel) }}"
                           class="edit-btn">
                            Modifier
                        </a>

                        <form action="{{ route('admin.hotels.destroy', $hotel) }}"
                              method="POST"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet hôtel ?')">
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
                    <td colspan="6">Aucun hôtel trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

    <div class="pagination-container">
    {{ $hotels->links('pagination::default') }}
</div>

@endsection
