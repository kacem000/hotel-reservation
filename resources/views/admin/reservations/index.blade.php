 @extends('layouts.admin')

@section('content')
<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <h1>Gestion des réservations</h1>
            <p>Consulter et gérer les réservations des clients.</p>
        </div>
    </div>

    {{-- Messages --}}
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    {{-- Filtre --}}
    <form action="{{ route('admin.reservations.index') }}" method="GET"
          class="admin-filter-form">

        <select name="status">
            <option value="">Tous les statuts</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                En attente
            </option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                Confirmée
            </option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                Terminée
            </option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                Annulée
            </option>
        </select>

        <button type="submit" class="admin-btn">Filtrer</button>

        <a href="{{ route('admin.reservations.index') }}" class="admin-btn">
            Réinitialiser
        </a>
    </form>

    {{-- Tableau --}}
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Hôtel</th>
                    <th>Chambre</th>
                    <th>Dates</th>
                    <th>Personnes</th>
                    <th>Prix total</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($reservations as $reservation)
                    <tr>
                        <td>#{{ $reservation->id }}</td>

                        <td>
                            {{ $reservation->user->name }}
                            <br>
                            <small>{{ $reservation->user->email }}</small>
                        </td>

                        <td>
                            {{ $reservation->room->roomType->hotel->name }}
                        </td>

                        <td>
                            {{ $reservation->room->room_number }}
                            <br>
                            <small>{{ $reservation->room->roomType->name }}</small>
                        </td>

                        <td>
                            {{ $reservation->check_in }}
                            <br>
                            au {{ $reservation->check_out }}
                        </td>

                        <td>{{ $reservation->guests }}</td>

                        <td>
                            {{ number_format($reservation->total_price, 2) }} DT
                        </td>

                        <td>
                            <span class="reservation-status {{ $reservation->status }}">
                                @switch($reservation->status)
                                    @case('pending') En attente @break
                                    @case('confirmed') Confirmée @break
                                    @case('completed') Terminée @break
                                    @case('cancelled') Annulée @break
                                    @default {{ $reservation->status }}
                                @endswitch
                            </span>
                        </td>

                        <td>
                            @if (in_array($reservation->status, ['pending', 'confirmed']))
                                <form action="{{ route('admin.reservations.update', $reservation) }}"
                                      method="POST"
                                      class="reservation-status-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" required>
                                        @if ($reservation->status === 'pending')
                                            <option value="confirmed">Confirmer</option>
                                        @endif

                                        @if ($reservation->status === 'confirmed')
                                            <option value="completed">Terminer</option>
                                        @endif

                                        <option value="cancelled">Annuler</option>
                                    </select>

                                    <button type="submit" class="admin-btn">
                                        Modifier
                                    </button>
                                </form>
                            @else
                                <span>___</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-table">
                            Aucune réservation trouvée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $reservations->links('pagination::default') }}
    </div>

</div>
@endsection