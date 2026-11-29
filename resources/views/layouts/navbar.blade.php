
<nav class="navbar">
    <div class="container navbar-content">

        <a href="{{ route('home') }}" class="logo">
            StayEasy<span>.</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5"></path>
                    <path d="M5 9.5V21h14V9.5"></path>
                    <path d="M9 21v-6h6v6"></path>
                </svg>
                Accueil
            </a>
            <a href="{{ route('hotels.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                    <path d="M9 21v-4h6v4"></path>
                    <path d="M8 8h2M14 8h2M8 12h2M14 12h2"></path>
                </svg>
                Hôtels
            </a>

            @auth
                <a href="{{ route('reservations.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                        <path d="M8 3v4M16 3v4M3 10h18"></path>
                        <path d="m9 15 2 2 4-4"></path>
                    </svg>
                    Mes réservations
                </a>
            @endauth
        </div>

        <div class="nav-actions">

            @guest
                <a href="{{ route('login') }}" class="btn-login">
                    Connexion
                </a>

                <a href="{{ route('register') }}" class="btn-register">
                    Inscription
                </a>
            @endguest

            @auth
                <span>Bonjour, {{ Auth::user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-login">
                        Déconnexion
                    </button>
                </form>
            @endauth

        </div>

    </div>
</nav>
