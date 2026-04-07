<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>KRAYA — @yield('titre', 'Gestion des Annonces')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}"/>
</head>
<body>

  {{-- ══ NAVBAR ══ --}}
  <nav class="navbar">
    <a href="{{ route('annonces.index') }}" class="navbar-brand">
      <div class="brand-logo">K</div>
      <span>KRAYA</span>
    </a>
    <div class="navbar-links">
      <a href="{{ route('annonces.index') }}"
         class="{{ request()->routeIs('annonces.index') ? 'active' : '' }}">
        Annonces
      </a>
      <a href="{{ route('annonces.create') }}"
         class="{{ request()->routeIs('annonces.create') ? 'active' : '' }}">
        + Publier
      </a>
    </div>
  </nav>

  {{-- ══ FLASH MESSAGE ══ --}}
  @if(session('succes'))
    <div class="flash-succes">
      {{ session('succes') }}
    </div>
  @endif

  {{-- ══ CONTENU PRINCIPAL ══ --}}
  <main class="main-content">
    @yield('contenu')
  </main>

  {{-- ══ FOOTER ══ --}}
  <footer class="footer">
    <p>
      <strong>KRAYA</strong> — Plateforme de colocation étudiante
      &nbsp;·&nbsp;
      <span class="footer-stack">Laravel MVC · Blade · MySQL</span>
    </p>
  </footer>

</body>
</html>
