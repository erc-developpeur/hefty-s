<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title') | Admin HEFTY'S</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,400..900;1,62..125,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php($unread = \App\Models\ContactMessage::whereNull('read_at')->count())

    <div class="admin">
        <nav class="admin-sidebar">
            <div class="footer-logo">HEFTY'S</div>
            <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>Tableau de bord</a>
            <a href="{{ route('admin.orders.index') }}" @class(['is-active' => request()->routeIs('admin.orders.*')])>Commandes</a>
            <a href="{{ route('admin.products.index') }}" @class(['is-active' => request()->routeIs('admin.products.*')])>Produits</a>
            <a href="{{ route('admin.categories.index') }}" @class(['is-active' => request()->routeIs('admin.categories.*')])>Catégories</a>
            <a href="{{ route('admin.messages.index') }}" @class(['is-active' => request()->routeIs('admin.messages.*')])>
                Messages
                @if ($unread)
                    <span class="cart-count">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}">← Voir le site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="link-button">Déconnexion</button>
            </form>
        </nav>

        <main class="admin-main">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    @include('partials.demo-banner')

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
