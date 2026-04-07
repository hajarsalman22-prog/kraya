{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/listings/index.blade.php
  Description : Page liste des annonces avec barre de recherche/filtre
--}}
@extends('layouts.app')

@section('title', __('nav.listings'))

@section('content')
<div style="padding:32px 40px">

  {{-- ══ BARRE DE RECHERCHE ══ --}}
  <form method="GET" action="{{ route('listings.index') }}" class="card search-card">
    <div class="search-grid">

      {{-- Ville --}}
      <div>
        <label class="flabel">{{ __('search.city') }}</label>
        <input type="text" name="city" value="{{ request('city') }}" placeholder="{{ __('search.city') }}"/>
      </div>

      {{-- Prix max --}}
      <div>
        <label class="flabel">
          {{ __('search.price') }}: <span id="price-display">{{ request('max_price', 50000) }}</span> MAD
        </label>
        <input type="range" name="max_price" min="1000" max="50000" step="500"
               value="{{ request('max_price', 50000) }}"
               style="width:100%;accent-color:var(--primary)"
               oninput="document.getElementById('price-display').textContent = (+this.value).toLocaleString()"/>
      </div>

      {{-- Type --}}
      <div>
        <label class="flabel">{{ __('search.type') }}</label>
        <select name="type">
          <option value="all"       {{ request('type','all') === 'all'       ? 'selected' : '' }}>{{ __('search.all') }}</option>
          <option value="studio"    {{ request('type') === 'studio'    ? 'selected' : '' }}>{{ __('search.studio') }}</option>
          <option value="apartment" {{ request('type') === 'apartment' ? 'selected' : '' }}>{{ __('search.apartment') }}</option>
          <option value="room"      {{ request('type') === 'room'      ? 'selected' : '' }}>{{ __('search.room') }}</option>
          <option value="coloc"     {{ request('type') === 'coloc'     ? 'selected' : '' }}>{{ __('search.coloc') }}</option>
        </select>
      </div>

      {{-- Bouton --}}
      <div>
        <button type="submit" class="btn btn-primary">🔍 {{ __('search.btn') }}</button>
      </div>
    </div>
  </form>

  {{-- ══ EN-TÊTE RÉSULTATS ══ --}}
  <div class="listings-header">
    <h2 style="font-size:20px;font-weight:700;color:var(--text)">
      {{ $listings->total() }} {{ __('search.results') }}
    </h2>

    @auth
      @if(in_array(auth()->user()->role, ['owner','admin']))
        <a href="{{ route('listings.create') }}" class="btn btn-primary">
          ✚ {{ __('dash.addListing') }}
        </a>
      @endif
    @endauth
  </div>

  {{-- ══ GRILLE D'ANNONCES ══ --}}
  @if($listings->isEmpty())
    <div class="empty-state">🏠 {{ __('search.noResults') }}</div>
  @else
    <div class="listing-grid">
      @foreach($listings as $listing)
        <a href="{{ route('listings.show', $listing) }}" class="card listing-card" style="text-decoration:none">

          {{-- Vignette colorée --}}
          <div class="listing-thumb" style="background:linear-gradient(135deg,{{ $listing->color }}cc,{{ $listing->color }}66)">
            <span>{{ $listing->typeIcon() }}</span>
            <div class="listing-thumb-badge">
              @if($listing->available)
                <span class="badge badge-success">{{ __('listing.available') }}</span>
              @else
                <span class="badge badge-muted">{{ __('listing.unavailable') }}</span>
              @endif
            </div>
            <div class="listing-thumb-rating">⭐ {{ $listing->rating }}</div>
          </div>

          {{-- Infos --}}
          <div class="listing-body">
            <div class="listing-title">{{ $listing->title }}</div>
            <div class="listing-city">📍 {{ $listing->city }}</div>

            <div class="listing-tags">
              @foreach($listing->amenities_array->take(3) as $amenity)
                <span class="listing-tag">{{ $amenity }}</span>
              @endforeach
            </div>

            <div class="listing-footer">
              <div>
                <span class="listing-price">{{ number_format($listing->price, 0, ',', ' ') }} MAD</span>
                <span class="listing-price-sub"> {{ __('listing.monthlyPrice') }}</span>
              </div>
              <span class="btn btn-primary btn-sm">{{ __('listing.details') }}</span>
            </div>
          </div>

        </a>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div style="margin-top:32px;display:flex;justify-content:center">
      {{ $listings->withQueryString()->links() }}
    </div>
  @endif

</div>
@endsection
