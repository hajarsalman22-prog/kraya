{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/layouts/navbar.blade.php
  Description : Barre de navigation principale (logo, liens, actions utilisateur)
--}}
<nav id="navbar">

  {{-- Logo --}}
  <a class="nav-logo" href="{{ route('landing') }}">
    <div class="nav-logo-box" id="nav-logo-box">
      @if(session('logo'))
        <img src="{{ session('logo') }}" alt="KRAYA Logo"/>
      @else
        <span id="nav-logo-letter">K</span>
      @endif
    </div>
    <span class="nav-logo-text">{{ __('app.name') }}</span>
  </a>

  {{-- Liens de navigation --}}
  <div class="nav-links" id="nav-links">
    <a href="{{ route('listings.index') }}"
       class="nav-link {{ request()->routeIs('listings.*') ? 'active' : '' }}">
      🏠 {{ __('nav.listings') }}
    </a>

    @auth
      <a href="{{ route('dashboard') }}"
         class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        📋 {{ __('nav.dashboard') }}
      </a>

      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.index') }}"
           class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
          ⚙️ {{ __('nav.admin') }}
        </a>
      @endif

      <a href="{{ route('settings.index') }}"
         class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
        🔧 {{ __('nav.settings') }}
      </a>
    @endauth
  </div>

  {{-- Actions (login / profil) --}}
  <div class="nav-actions" id="nav-actions">
    @auth
      <div class="user-pill">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <span style="font-size:13px;font-weight:600;color:var(--text)">
          {{ explode(' ', auth()->user()->name)[0] }}
        </span>

        @php $role = auth()->user()->role; @endphp
        @if($role === 'admin')
          <span class="badge badge-danger">admin</span>
        @elseif($role === 'owner')
          <span class="badge badge-primary">owner</span>
        @else
          <span class="badge badge-success">student</span>
        @endif
      </div>

      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">
          {{ __('nav.logout') }}
        </button>
      </form>
    @else
      <a href="{{ route('login') }}"   class="btn btn-ghost btn-sm">{{ __('nav.login') }}</a>
      <a href="{{ route('register') }}" class="btn btn-primary btn-sm">{{ __('nav.register') }}</a>
    @endauth
  </div>

</nav>
