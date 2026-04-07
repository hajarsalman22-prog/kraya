{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/listings/_form.blade.php
  Description : Formulaire partagé création/édition d'annonce
  Variables reçues :
    - $listing  : Listing|null  (null = création)
    - $action   : string        (URL du formulaire)
    - $method   : 'POST'|'PUT'
--}}
@php
  $colors = ['#0EA5E9','#10B981','#8B5CF6','#F59E0B','#EF4444','#06B6D4','#EC4899','#F97316'];
  $selectedColor = old('color', $listing->color ?? '#0EA5E9');
  $types = [
    ['studio',    '🏠', __('search.studio')],
    ['room',      '🛏️', __('search.room')],
    ['apartment', '🏢', __('search.apartment')],
    ['coloc',     '👥', __('search.coloc')],
  ];
  $selectedType = old('type', $listing->type ?? 'studio');
@endphp

<form method="POST" action="{{ $action }}" class="card add-card" id="listing-form">
  @csrf
  @if($method === 'PUT') @method('PUT') @endif

  @if($errors->any())
    <div style="background:#fee2e2;border-radius:10px;padding:14px 18px;margin-bottom:20px;color:#991b1b;font-size:14px">
      <strong>Erreurs :</strong>
      <ul style="margin-top:6px;padding-left:18px">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="form-grid">

    {{-- Titre --}}
    <div class="full-col">
      <label class="flabel">{{ __('addListing.titleField') }}</label>
      <input type="text" name="title"
             value="{{ old('title', $listing->title ?? '') }}"
             placeholder="Ex: Studio étudiant centre-ville" required/>
    </div>

    {{-- Ville --}}
    <div>
      <label class="flabel">{{ __('addListing.city') }}</label>
      <input type="text" name="city"
             value="{{ old('city', $listing->city ?? '') }}"
             placeholder="Ex: Casablanca" required/>
    </div>

    {{-- Prix --}}
    <div>
      <label class="flabel">{{ __('addListing.price') }}</label>
      <input type="number" name="price" min="500" max="200000"
             value="{{ old('price', $listing->price ?? '') }}"
             placeholder="Ex: 15000" required/>
    </div>

    {{-- Type --}}
    <div class="full-col">
      <label class="flabel">{{ __('addListing.type') }}</label>
      <div class="type-grid" id="type-grid">
        @foreach($types as [$val, $icon, $label])
          <button type="button"
                  class="type-btn {{ $selectedType === $val ? 'active' : '' }}"
                  data-type="{{ $val }}"
                  onclick="selectType('{{ $val }}')">
            <span class="type-icon">{{ $icon }}</span>
            {{ $label }}
          </button>
        @endforeach
      </div>
      <input type="hidden" name="type" id="type-input" value="{{ $selectedType }}"/>
    </div>

    {{-- Description --}}
    <div class="full-col">
      <label class="flabel">{{ __('addListing.desc') }}</label>
      <textarea name="desc" placeholder="Description de votre logement...">{{ old('desc', $listing->desc ?? '') }}</textarea>
    </div>

    {{-- Équipements --}}
    <div class="full-col">
      <label class="flabel">{{ __('addListing.amenities') }}</label>
      <input type="text" name="amenities"
             value="{{ old('amenities', $listing ? implode(', ', $listing->amenities_array->toArray()) : '') }}"
             placeholder="WiFi, Meublé, Parking..."/>
    </div>

    {{-- Couleur de carte --}}
    <div class="full-col">
      <label class="flabel">Couleur de la carte</label>
      <div class="color-dots" id="color-dots">
        @foreach($colors as $color)
          <div class="color-dot {{ $selectedColor === $color ? 'active' : '' }}"
               style="background:{{ $color }}"
               onclick="selectColor('{{ $color }}')">
          </div>
        @endforeach
      </div>
      <input type="hidden" name="color" id="color-input" value="{{ $selectedColor }}"/>
    </div>

  </div>

  {{-- Boutons d'action --}}
  <div class="form-actions">
    <a href="{{ route('dashboard') }}" class="btn btn-ghost">{{ __('addListing.cancel') }}</a>
    <button type="submit" class="btn btn-primary">
      {{ $listing ? __('addListing.update') : __('addListing.submit') }}
    </button>
  </div>
</form>

@push('scripts')
<script>
  function selectType(val) {
    document.getElementById('type-input').value = val;
    document.querySelectorAll('.type-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.type === val);
    });
  }

  function selectColor(color) {
    document.getElementById('color-input').value = color;
    document.querySelectorAll('.color-dot').forEach(dot => {
      dot.classList.toggle('active', dot.style.background === color || dot.style.backgroundColor === color);
    });
  }
</script>
@endpush
