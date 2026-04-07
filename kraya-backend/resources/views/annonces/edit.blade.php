{{--
  KRAYA — Gestion d'Annonces
  Fichier : resources/views/annonces/edit.blade.php
  Route   : GET  /annonces/{annonce}/edit  →  AnnonceController@edit
            PUT  /annonces/{annonce}        →  AnnonceController@update
--}}
@extends('layouts.app')

@section('titre', 'Modifier — ' . $annonce->titre)

@section('contenu')

<div class="form-page">

  <div class="form-header">
    <a href="{{ route('annonces.show', $annonce) }}" class="back-link">← Retour au détail</a>
    <h1 class="form-title">Modifier l'annonce</h1>
    <p class="form-subtitle">ID #{{ $annonce->id }} — Modifiez les champs ci-dessous.</p>
  </div>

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

  {{-- NOTE : PUT via @method('PUT') car les navigateurs ne supportent que GET/POST --}}
  <form method="POST" action="{{ route('annonces.update', $annonce) }}" class="annonce-form">
    @csrf
    @method('PUT')

    <div class="form-grid">

      <div class="form-group full-width">
        <label class="form-label" for="titre">Titre *</label>
        <input type="text" id="titre" name="titre"
               value="{{ old('titre', $annonce->titre) }}"
               class="form-input {{ $errors->has('titre') ? 'input-error' : '' }}"
               required/>
        @error('titre') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="ville">Ville *</label>
        <input type="text" id="ville" name="ville"
               value="{{ old('ville', $annonce->ville) }}"
               class="form-input {{ $errors->has('ville') ? 'input-error' : '' }}"
               required/>
        @error('ville') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="prix">Prix mensuel (MAD) *</label>
        <input type="number" id="prix" name="prix"
               value="{{ old('prix', $annonce->prix) }}"
               min="0" step="0.01"
               class="form-input {{ $errors->has('prix') ? 'input-error' : '' }}"
               required/>
        @error('prix') <span class="field-error">{{ $message }}</span> @enderror
      </div>

      <div class="form-group full-width">
        <label class="form-label">Type de logement *</label>
        <div class="type-grid">
          @foreach([
            ['studio','🏠','Studio'],
            ['chambre','🛏️','Chambre'],
            ['appartement','🏢','Appartement'],
            ['colocation','👥','Colocation'],
          ] as [$val,$icone,$libelle])
            <label class="type-option {{ old('type',$annonce->type) === $val ? 'selected' : '' }}">
              <input type="radio" name="type" value="{{ $val }}"
                     {{ old('type',$annonce->type) === $val ? 'checked' : '' }}
                     onchange="document.querySelectorAll('.type-option').forEach(e=>e.classList.remove('selected'));this.closest('.type-option').classList.add('selected')"
                     style="display:none"/>
              <span class="type-icone">{{ $icone }}</span>
              <span class="type-libelle">{{ $libelle }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Couleur</label>
        <div class="couleur-picker">
          @foreach(['#0EA5E9','#10B981','#8B5CF6','#F59E0B','#EF4444','#06B6D4','#EC4899','#F97316'] as $couleur)
            <label class="couleur-dot {{ old('couleur',$annonce->couleur) === $couleur ? 'active' : '' }}"
                   style="background:{{ $couleur }}">
              <input type="radio" name="couleur" value="{{ $couleur }}"
                     {{ old('couleur',$annonce->couleur) === $couleur ? 'checked' : '' }}
                     onchange="document.querySelectorAll('.couleur-dot').forEach(e=>e.classList.remove('active'));this.closest('.couleur-dot').classList.add('active')"
                     style="display:none"/>
            </label>
          @endforeach
        </div>
      </div>

      {{-- Disponibilité ────────────────────────── --}}
      <div class="form-group">
        <label class="form-label">Disponibilité</label>
        <label class="toggle-label">
          <input type="checkbox" name="disponible" value="1"
                 {{ old('disponible', $annonce->disponible) ? 'checked' : '' }}
                 class="toggle-input"/>
          <span class="toggle-track">
            <span class="toggle-thumb"></span>
          </span>
          <span class="toggle-text">Disponible</span>
        </label>
      </div>

      <div class="form-group full-width">
        <label class="form-label" for="description">Description *</label>
        <textarea id="description" name="description" rows="5"
                  class="form-input form-textarea {{ $errors->has('description') ? 'input-error' : '' }}"
                  required>{{ old('description', $annonce->description) }}</textarea>
        @error('description') <span class="field-error">{{ $message }}</span> @enderror
      </div>

    </div>

    <div class="form-actions">
      <a href="{{ route('annonces.show', $annonce) }}" class="btn-annuler">Annuler</a>
      <button type="submit" class="btn-primary btn-submit">💾 Enregistrer les modifications</button>
    </div>

  </form>
</div>

@endsection
