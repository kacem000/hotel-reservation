
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration - StayEasy')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">

    <div class="admin-layout">

        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-logo">
                StayEasy<span>.</span>
            </a>

            <p class="sidebar-label">ADMINISTRATION</p>

            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}">
                    Tableau de bord
                </a>

                <a href="{{ route('admin.hotels.index') }}">
                    Gestion des hôtels
                </a>

                <a href="{{ route('admin.room-types.index') }}">
                    Gestion des types de chambres
                </a>

                <a href="{{ route('admin.rooms.index') }}">
                    Gestion des chambres
                </a>

                <a href="{{ route('admin.reservations.index') }}">
                    Réservations
                </a>

                <a href="{{ route('admin.users.index') }}">
                    <span>Utilisateurs</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}">
                    <span>Avis clients</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <span>Administration</span>
                <span>{{ Auth::user()->name }}</span>
            </header>

            <div class="admin-content">
                @yield('content')
            </div>
        </main>

    </div>

</body>
</html>
