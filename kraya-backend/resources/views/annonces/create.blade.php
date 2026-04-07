{{--
  KRAYA — Gestion d'Annonces
  Fichier : resources/views/annonces/create.blade.php
  Route   : GET /annonces/create  →  AnnonceController@create
            POST /annonces         →  AnnonceController@store
--}}
@extends('layouts.app')

@section('titre', 'Publier une annonce')

@section('contenu')

<div class="form-page">

  {{-- En-tête ──────────────────────────────── --}}
  <div class="form-header">
    <a href="{{ route('annonces.index') }}" class="back-link">← Retour aux annonces</a>
    <h1 class="form-title">Publier une annonce</h1>
    <p class="form-subtitle">Remplissez le formulaire pour mettre votre logement en ligne.</p>
  </div>

  {{-- Erreurs de validation ──────────────────── --}}
  @if($errors->any())
    <div class="form-errors">
      <strong>⚠️ Veuillez corriger les erreurs :</strong>
      <ul>
        @foreach($errors->all() as $erreur)
          <li>{{ $erreur }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Formulaire ────────────────────────────── --}}
  <form method="POST" action="{{ route('annonces.store') }}" class="annonce-form">
    @csrf

    <div class="form-grid">

      {{-- Titre ──────────────────────────────── --}}
      <div class="form-group full-width">
        <label class="form-label" for="titre">Titre de l'annonce *</label>
        <input type="text" id="titre" name="titre"
               value="{{ old('titre') }}"
               placeholder="Ex : Studio meublé près de l'université"
               class="form-input {{ $errors->has('titre') ? 'input-error' : '' }}"
               required/>
        @error('titre')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Ville ───────────────────────────────── --}}
      <div class="form-group">
        <label class="form-label" for="ville">Ville *</label>
        <input type="text" id="ville" name="ville"
               value="{{ old('ville') }}"
               placeholder="Ex : Casablanca"
               class="form-input {{ $errors->has('ville') ? 'input-error' : '' }}"
               required/>
        @error('ville')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Prix ────────────────────────────────── --}}
      <div class="form-group">
        <label class="form-label" for="prix">Prix mensuel (MAD) *</label>
        <input type="number" id="prix" name="prix"
               value="{{ old('prix') }}"
               placeholder="Ex : 3500"
               min="0" step="0.01"
               class="form-input {{ $errors->has('prix') ? 'input-error' : '' }}"
               required/>
        @error('prix')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Type ────────────────────────────────── --}}
      <div class="form-group full-width">
        <label class="form-label">Type de logement *</label>
        <div class="type-grid">
          @foreach([
            ['studio',      '🏠', 'Studio'],
            ['chambre',     '🛏️', 'Chambre'],
            ['appartement', '🏢', 'Appartement'],
            ['colocation',  '👥', 'Colocation'],
          ] as [$val, $icone, $libelle])
            <label class="type-option {{ old('type', 'studio') === $val ? 'selected' : '' }}">
              <input type="radio" name="type" value="{{ $val }}"
                     {{ old('type', 'studio') === $val ? 'checked' : '' }}
                     onchange="document.querySelectorAll('.type-option').forEach(e=>e.classList.remove('selected'));this.closest('.type-option').classList.add('selected')"/>
              <span class="type-icone">{{ $icone }}</span>
              <span class="type-libelle">{{ $libelle }}</span>
            </label>
          @endforeach
        </div>
        @error('type')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Couleur de la carte ──────────────────── --}}
      <div class="form-group">
        <label class="form-label">Couleur de la carte</label>
        <div class="couleur-picker">
          @foreach(['#0EA5E9','#10B981','#8B5CF6','#F59E0B','#EF4444','#06B6D4','#EC4899','#F97316'] as $couleur)
            <label class="couleur-dot {{ old('couleur','#0EA5E9') === $couleur ? 'active' : '' }}"
                   style="background:{{ $couleur }}">
              <input type="radio" name="couleur" value="{{ $couleur }}"
                     {{ old('couleur','#0EA5E9') === $couleur ? 'checked' : '' }}
                     onchange="document.querySelectorAll('.couleur-dot').forEach(e=>e.classList.remove('active'));this.closest('.couleur-dot').classList.add('active')"
                     style="display:none"/>
            </label>
          @endforeach
        </div>
      </div>

      {{-- Description ─────────────────────────── --}}
      <div class="form-group full-width">
        <label class="form-label" for="description">Description *</label>
        <textarea id="description" name="description" rows="5"
                  placeholder="Décrivez votre logement : surface, équipements, proximité des transports..."
                  class="form-input form-textarea {{ $errors->has('description') ? 'input-error' : '' }}"
                  required>{{ old('description') }}</textarea>
        @error('description')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

    </div>{{-- /.form-grid --}}

    {{-- Actions ─────────────────────────────── --}}
    <div class="form-actions">
      <a href="{{ route('annonces.index') }}" class="btn-annuler">Annuler</a>
      <button type="submit" class="btn-primary btn-submit">
        ✚ Publier l'annonce
      </button>
    </div>

  </form>

</div>

@endsection
