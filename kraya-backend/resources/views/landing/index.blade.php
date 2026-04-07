{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/landing/index.blade.php
  Description : Page d'accueil (Hero, Stats, Features, CTA Banner, Footer)
--}}
@extends('layouts.app')

@section('title', __('app.tagline'))

@section('content')

  {{-- ══════════════ HERO ══════════════ --}}
  <section id="hero-section">
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>

    <div class="hero-inner">
      <span class="hero-badge">✦ {{ __('hero.badge') }}</span>

      <h1 class="hero-title">
        {!! nl2br(e(__('hero.title'))) !!}
      </h1>

      <p class="hero-sub">{{ __('hero.sub') }}</p>

      <div class="hero-btns">
        <a href="{{ route('listings.index') }}" class="btn btn-primary btn-lg">
          🔍 {{ __('hero.cta1') }}
        </a>

        @auth
          <a href="{{ route('listings.create') }}" class="btn btn-outline btn-lg">
            ✚ {{ __('hero.cta2') }}
          </a>
        @else
          <a href="{{ route('register') }}" class="btn btn-outline btn-lg">
            ✚ {{ __('hero.cta2') }}
          </a>
        @endauth
      </div>
    </div>
  </section>

  {{-- ══════════════ STATS ══════════════ --}}
  <section id="stats-bar">
    <div class="stats-grid">
      @foreach(__('stats') as $stat)
        <div>
          <div class="stat-n">{{ $stat['n'] }}</div>
          <div class="stat-l">{{ $stat['l'] }}</div>
        </div>
      @endforeach
    </div>
  </section>

  {{-- ══════════════ FEATURES ══════════════ --}}
  <section id="features-section">
    <h2 class="features-title">{{ __('hero.whyTitle') }}</h2>
    <div class="features-grid">
      @foreach(__('features') as $feature)
        <div class="card feature-card">
          <div class="feature-icon">{{ $feature['icon'] }}</div>
          <div class="feature-title">{{ $feature['t'] }}</div>
          <div class="feature-desc">{{ $feature['d'] }}</div>
        </div>
      @endforeach
    </div>
  </section>

  {{-- ══════════════ CTA BANNER ══════════════ --}}
  <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark, #0284C7))">
    <h2>{{ __('hero.ctaBannerTitle') }}</h2>
    <p>{{ __('hero.ctaBannerSub') }}</p>
    <a href="{{ route('register') }}"
       style="background:#fff;color:var(--primary);padding:14px 32px;font-size:16px;font-weight:700;border-radius:10px;display:inline-block;text-decoration:none">
      {{ __('hero.ctaBannerBtn') }}
    </a>
  </div>

  {{-- ══════════════ FOOTER ══════════════ --}}
  <footer>
    <div style="max-width:700px;margin:0 auto">
      <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:16px">
        <div style="width:32px;height:32px;border-radius:8px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:16px">K</div>
        <span style="font-weight:800;font-size:18px;color:var(--primary);font-family:var(--font-serif)">{{ __('app.name') }}</span>
      </div>
      <p style="color:var(--text-muted);font-size:14px;margin-bottom:8px">{{ __('footer.desc') }}</p>
      <p style="color:var(--text-muted);font-size:12px;margin-bottom:4px">{{ __('footer.team') }}</p>
      <p style="color:var(--text-muted);font-size:12px;margin-bottom:4px">{{ __('footer.made') }}</p>
      <p style="color:var(--text-muted);font-size:12px">{{ __('footer.rights') }}</p>
    </div>
  </footer>

@endsection
