{{--
  KRAYA — Gestion d'Annonces
  Fichier : resources/views/annonces/show.blade.php
  Route   : GET /annonces/{annonce}  →  AnnonceController@show
--}}
@extends('layouts.app')

@section('titre', $annonce->titre)

@section('contenu')

<a href="{{ route('annonces.index') }}" class="back-link">← Retour aux annonces</a>

<div class="show-grid">

  {{-- Vignette ──────────────────────────────── --}}
  <div class="show-thumb"
       style="background: linear-gradient(135deg, {{ $annonce->couleur }}cc, {{ $annonce->couleur }}44)">
    <span style="font-size: 80px">{{ $annonce->icone() }}</span>
    <span class="annonce-badge {{ $annonce->disponible ? 'badge-dispo' : 'badge-indispo' }}"
          style="position:absolute;top:20px;right:20px">
      {{ $annonce->disponible ? '✅ Disponible' : '🔒 Indisponible' }}
    </span>
  </div>

  {{-- Détails ───────────────────────────────── --}}
  <div class="show-details">

    <div class="show-meta">
      <span class="show-type">{{ ucfirst($annonce->type) }}</span>
      <span class="show-date">Publiée le {{ $annonce->created_at->format('d/m/Y') }}</span>
    </div>

    <h1 class="show-titre">{{ $annonce->titre }}</h1>
    <p class="show-ville">📍 {{ $annonce->ville }}</p>
    <p class="show-desc">{{ $annonce->description }}</p>

    <div class="show-prix">{{ $annonce->prixFormate() }}</div>

    {{-- Métadonnées ──────────────────────────── --}}
    <div class="show-meta-table">
      <div class="meta-row">
        <span class="meta-key">ID</span>
        <span class="meta-val">#{{ $annonce->id }}</span>
      </div>
      <div class="meta-row">
        <span class="meta-key">Type</span>
        <span class="meta-val">{{ ucfirst($annonce->type) }}</span>
      </div>
      <div class="meta-row">
        <span class="meta-key">Statut</span>
        <span class="meta-val">{{ $annonce->disponible ? 'Disponible' : 'Indisponible' }}</span>
      </div>
      <div class="meta-row">
        <span class="meta-key">Créée le</span>
        <span class="meta-val">{{ $annonce->created_at->format('d/m/Y à H:i') }}</span>
      </div>
      <div class="meta-row">
        <span class="meta-key">Modifiée le</span>
        <span class="meta-val">{{ $annonce->updated_at->format('d/m/Y à H:i') }}</span>
      </div>
    </div>

    {{-- Actions ─────────────────────────────── --}}
    <div class="show-actions">
      <a href="{{ route('annonces.edit', $annonce) }}" class="btn-primary">✏️ Modifier</a>
      <form method="POST" action="{{ route('annonces.destroy', $annonce) }}"
            onsubmit="return confirm('Supprimer définitivement cette annonce ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">🗑️ Supprimer</button>
      </form>
    </div>

  </div>
</div>

@endsection
