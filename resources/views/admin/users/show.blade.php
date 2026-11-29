@extends('layouts.admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Détails du client</h1>
        <p>Informations personnelles et historique des réservations.</p>
    </div>

    <a href="{{ route('admin.users.index') }}" class="admin-btn">
        Retour aux utilisateurs
    </a>
</div>

{{-- Informations du client --}}
<div class="admin-form-container" style="margin-bottom: 30px;">

    <h2>Informations personnelles</h2>

    <div class="admin-form-group">
        <label>Nom complet</label>
        <p>{{ $user->name }}</p>
    </div>

    <div class="admin-form-group">
        <label>Adresse e-mail</label>
        <p>{{ $user->email }}</p>
    </div>

    <div class="admin-form-group">
        <label>Téléphone</label>
        <p>{{ $user->phone ?? 'Non renseigné' }}</p>
    </div>

    <div class="admin-form-group">
        <label>Date d'inscription</label>
        <p>{{ $user->created_at->format('d/m/Y') }}</p>
    </div>

    <div class="admin-form-group">
        <label>Nombre de réservations</label>
        <p>{{ $user->reservations->count() }}</p>
    </div>

</div>

{{-- Historique des réservations --}}
<div class="admin-page-header">
    <div>
        <h2>Historique des réservations</h2>
    </div>
</div>

<div class="admin-table-container">
    <table class="admin-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Hôtel</th>
                <th>Chambre</th>
                <th>Arrivée</th>
                <th>Départ</th>
                <th>Montant</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>
            @forelse($user->reservations as $reservation)
                <tr>
                    <td>#{{ $reservation->id }}</td>

                    <td>
                        {{ $reservation->room->roomType->hotel->name }}
                    </td>

                    <td>
                        {{ $reservation->room->room_number }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ number_format($reservation->total_price, 2) }} DT
                    </td>

                    <td>
                        {{ ucfirst($reservation->status) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">
                        Ce client n'a effectué aucune réservation.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>

@endsection