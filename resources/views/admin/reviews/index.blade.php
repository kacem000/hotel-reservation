@extends('layouts.admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Gestion des avis</h1>
        <p>Consultez et gérez les avis publiés par les clients.</p>
    </div>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Hôtel</th>
                <th>Note</th>
                <th>Commentaire</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($reviews as $review)
                <tr>
                    <td>{{ $review->user->name }}</td>

                    <td>
                        {{ $review->reservation->room->roomType->hotel->name }}
                    </td>

                    <td>
                        <span style="color: #f59e0b;">
                            {{ str_repeat('★', $review->rating) }}
                            {{ str_repeat('☆', 5 - $review->rating) }}
                        </span>
                    </td>

                    <td>
                        {{ $review->comment ?: 'Aucun commentaire' }}
                    </td>

                    <td>
                        {{ $review->created_at->format('d/m/Y') }}
                    </td>

                    <td>
                        <form
                            action="{{ route('admin.reviews.destroy', $review) }}"
                            method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cet avis ?')"
                        >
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
                    <td colspan="6" style="text-align: center;">
                        Aucun avis publié pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="admin-pagination">
    {{ $reviews->links('pagination::default') }}
</div>

@endsection