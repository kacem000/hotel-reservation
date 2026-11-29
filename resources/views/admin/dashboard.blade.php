
@extends('layouts.admin')

@section('title', 'Tableau de bord - StayEasy')

@section('content')

<div class="dashboard-header">
    <div>
        <h1>Tableau de bord</h1>
        <p>Bienvenue dans votre espace administration.</p>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <h3>Total hôtels</h3>
        <p>{{ $totalHotels }}</p>
    </div>

    <div class="stat-card">
        <h3>Total chambres</h3>
        <p>{{ $totalRooms }}</p>
    </div>

    <div class="stat-card">
        <h3>Réservations</h3>
        <p>{{ $totalReservations }}</p>
    </div>

    <div class="stat-card">
        <h3>Clients</h3>
        <p>{{ $totalUsers }}</p>
    </div>
    {{-- Réservations en attente --}}
<div class="stat-card">
    <div class="stat-card-info">
        <h3>Réservations en attente</h3>
        <p>{{ $pendingReservations }}</p>
    </div>
</div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Revenus générés</h3>
                <p>{{ number_format($totalRevenue, 2) }} DT</p>
            </div>
        </div>
</div>

@endsection
