{{--
  KRAYA — Gestion d'Annonces
  Fichier : resources/views/annonces/index.blade.php
  Route   : GET /annonces  →  AnnonceController@index
--}}
@extends('layouts.app')

@section('titre', 'Toutes les annonces')

@section('contenu')

{{-- ══ EN-TÊTE PAGE ══ --}}
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-title">Annonces</h1>
    <span class="page-count">{{ $annonces->total() }} logement(s)</span>
  </div>
  <a href="{{ route('annonces.create') }}" class="btn-primary">
    ＋ Publier une annonce
  </a>
</div>

{{-- ══ FILTRES ══ --}}
<form method="GET" action="{{ route('annonces.index') }}" class="filter-bar">
  <div class="filter-group">
    <label class="filter-label">Ville</label>
    <input type="text" name="ville" value="{{ request('ville') }}"
           placeholder="Ex : Casablanca" class="filter-input"/>
  </div>
  <div class="filter-group">
    <label class="filter-label">Type</label>
    <select name="type" class="filter-input">
      <option value="tous" {{ request('type','tous') === 'tous' ? 'selected' : '' }}>Tous</option>
      <option value="studio"      {{ request('type') === 'studio'      ? 'selected' : '' }}>Studio</option>
      <option value="chambre"     {{ request('type') === 'chambre'     ? 'selected' : '' }}>Chambre</option>
      <option value="appartement" {{ request('type') === 'appartement' ? 'selected' : '' }}>Appartement</option>
      <option value="colocation"  {{ request('type') === 'colocation'  ? 'selected' : '' }}>Colocation</option>
    </select>
  </div>
  <div class="filter-group">
    <label class="filter-label">Prix max (MAD)</label>
    <input type="number" name="prix_max" value="{{ request('prix_max') }}"
           placeholder="Ex : 5000" class="filter-input"/>
  </div>
  <button type="submit" class="btn-filter">Rechercher</button>
  <a href="{{ route('annonces.index') }}" class="btn-reset">Réinitialiser</a>
</form>

{{-- ══ GRILLE D'ANNONCES ══ --}}
@if($annonces->isEmpty())
  <div class="empty-state">
    <div class="empty-icon">🏠</div>
    <p>Aucune annonce trouvée.</p>
    <a href="{{ route('annonces.create') }}" class="btn-primary">Publier la première</a>
  </div>
@else
  <div class="annonces-grid">
    @foreach($annonces as $annonce)
      <div class="annonce-card">

        {{-- Vignette colorée ──────────────────────── --}}
        <div class="annonce-thumb"
             style="background: linear-gradient(135deg, {{ $annonce->couleur }}cc, {{ $annonce->couleur }}55)">
          <span class="annonce-thumb-icon">{{ $annonce->icone() }}</span>
          <span class="annonce-badge {{ $annonce->disponible ? 'badge-dispo' : 'badge-indispo' }}">
            {{ $annonce->disponible ? 'Disponible' : 'Indisponible' }}
          </span>
        </div>

        {{-- Corps ────────────────────────────────── --}}
        <div class="annonce-body">
          <div class="annonce-type">{{ ucfirst($annonce->type) }}</div>
          <h2 class="annonce-titre">{{ $annonce->titre }}</h2>
          <p class="annonce-ville">📍 {{ $annonce->ville }}</p>
          <p class="annonce-desc">{{ Str::limit($annonce->description, 80) }}</p>

          <div class="annonce-footer">
            <span class="annonce-prix">{{ $annonce->prixFormate() }}</span>
            <div class="annonce-actions">
              <a href="{{ route('annonces.show', $annonce) }}"   class="btn-sm btn-voir">Voir</a>
              <a href="{{ route('annonces.edit', $annonce) }}"   class="btn-sm btn-edit">✏️</a>
              <form method="POST" action="{{ route('annonces.destroy', $annonce) }}"
                    onsubmit="return confirm('Supprimer cette annonce ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-sm btn-del">🗑️</button>
              </form>
            </div>
          </div>
        </div>

      </div>
    @endforeach
  </div>

  {{-- Pagination --}}
  <div class="pagination-wrap">
    {{ $annonces->withQueryString()->links() }}
  </div>
@endif

@endsection
