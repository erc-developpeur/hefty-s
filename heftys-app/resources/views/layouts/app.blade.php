<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smash burgers généreux') | HEFTY'S Burger</title>
    <meta name="description" content="@yield('description', 'HEFTY\'S Burger : smash burgers, poulet croustillant et frites maison. Commandez en ligne, à emporter ou en livraison.')">

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,400..900;1,62..125,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="{{ route('home') }}" class="logo" aria-label="Accueil HEFTY'S">
                <img src="{{ asset('images/logo.png') }}" alt="HEFTY'S">
            </a>

            <nav class="main-nav" id="main-nav">
                <a href="{{ route('menu.index') }}" @class(['is-active' => request()->routeIs('menu.*')])>La carte</a>
                <a href="{{ route('home') }}#nouveautes">Nouveautés</a>
                <a href="{{ route('contact.create') }}" @class(['is-active' => request()->routeIs('contact.*')])>Restaurants</a>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                @endauth
            </nav>

            <div class="header-actions">
                @auth
                    <a href="{{ route('account') }}" class="hide-mobile">Mon compte</a>
                @else
                    <a href="{{ route('login') }}" class="hide-mobile">Connexion</a>
                @endauth

                <a href="{{ route('cart.index') }}" class="btn btn--small">
                    <span>Panier <span class="cart-count">{{ $cartCount }}</span></span>
                </a>
            </div>

            <button class="menu-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Ouvrir le menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    @include('partials.flash')

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">HEFTY'S</div>
                    <p class="muted">Des smash burgers généreux, faits minute, depuis 2024.</p>
                </div>
                <div>
                    <h3>Commander</h3>
                    <ul>
                        <li><a href="{{ route('menu.index') }}">La carte</a></li>
                        <li><a href="{{ route('cart.index') }}">Mon panier</a></li>
                        <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Mon compte</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Nous trouver</h3>
                    <ul>
                        <li><a href="{{ route('contact.create') }}">Nos restaurants</a></li>
                        <li><a href="tel:{{ str_replace(' ', '', config('heftys.phone')) }}">{{ config('heftys.phone') }}</a></li>
                        <li><a href="mailto:{{ config('heftys.email') }}">{{ config('heftys.email') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                © {{ date('Y') }} HEFTY'S Burger. Projet portfolio réalisé avec Laravel.
            </div>
        </div>
    </footer>

    @include('partials.demo-banner')

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
