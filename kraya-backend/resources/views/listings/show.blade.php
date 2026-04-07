{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/listings/show.blade.php
  Description : Page de détail d'une annonce + formulaire de réservation
--}}
@extends('layouts.app')

@section('title', $listing->title)

@section('content')
<div class="detail-wrap">

  {{-- Retour --}}
  <a href="{{ route('listings.index') }}" class="back-btn">
    ← {{ __('listing.back') }}
  </a>

  <div class="detail-grid">

    {{-- ══════ COLONNE GAUCHE : infos annonce ══════ --}}
    <div>

      {{-- Vignette --}}
      <div class="detail-thumb" style="background:linear-gradient(135deg,{{ $listing->color }}cc,{{ $listing->color }}66)">
        <span>{{ $listing->typeIcon() }}</span>
        <div class="detail-thumb-badge">
          @if($listing->available)
            <span class="badge badge-success">{{ __('listing.available') }}</span>
          @else
            <span class="badge badge-muted">{{ __('listing.unavailable') }}</span>
          @endif
        </div>
      </div>

      {{-- Détails --}}
      <div class="card detail-main">
        <div class="detail-actions-row">
          <div>
            <h1 style="font-size:26px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:8px">
              {{ $listing->title }}
            </h1>
            <p style="color:var(--text-muted);font-size:15px;margin-bottom:12px">📍 {{ $listing->city }}</p>
            <span style="background:#FEF9C3;color:#713F12;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:700">
              ⭐ {{ $listing->rating }} / 5
            </span>
          </div>
          <div style="text-align:right">
            <div class="detail-price-big">{{ number_format($listing->price, 0, ',', ' ') }} MAD</div>
            <div style="font-size:13px;color:var(--text-muted)">{{ __('listing.monthlyPrice') }}</div>
          </div>
        </div>

        {{-- Description --}}
        <div style="margin-bottom:20px">
          <h3 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:10px">{{ __('listing.desc') }}</h3>
          <p style="color:var(--text-muted);line-height:1.7;font-size:14px">{{ $listing->desc }}</p>
        </div>

        {{-- Équipements --}}
        <div>
          <h3 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:12px">{{ __('listing.amenities') }}</h3>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            @foreach($listing->amenities_array as $amenity)
              <span style="background:var(--primary-faded);color:var(--primary);padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600">
                {{ $amenity }}
              </span>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    {{-- ══════ COLONNE DROITE : réservation ══════ --}}
    <div>
      <div class="card reservation-card">
        <h3 style="font-size:18px;font-weight:700;color:var(--text);font-family:var(--font-serif);margin-bottom:20px">
          📬 {{ __('listing.reservationTitle') }}
        </h3>

        @if(session('reservation_sent'))
          <div style="text-align:center;padding:30px 0">
            <div style="font-size:48px;margin-bottom:16px">✅</div>
            <p style="color:var(--success);font-weight:700;font-size:16px">{{ __('toast.sent') }}</p>
          </div>

        @elseif($listing->available)
          <form method="POST" action="{{ route('reservations.store') }}"
                style="display:flex;flex-direction:column;gap:16px">
            @csrf
            <input type="hidden" name="listing_id" value="{{ $listing->id }}"/>

            <div>
              <label class="flabel">{{ __('listing.reqDate') }}</label>
              <input type="date" name="date" value="{{ old('date') }}" required/>
            </div>

            <div>
              <label class="flabel">{{ __('listing.yourMsg') }}</label>
              <textarea name="message" placeholder="{{ __('listing.yourMsg') }}">{{ old('message') }}</textarea>
            </div>

            @guest
              <p style="text-align:center;font-size:12px;color:var(--text-muted)">
                {{ __('listing.loginRequired') }}
                <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700">
                  {{ __('nav.login') }}
                </a>
              </p>
            @endguest

            <button type="submit" class="btn btn-primary"
                    style="justify-content:center;width:100%"
                    @guest disabled @endguest>
              📨 {{ __('listing.sendReq') }}
            </button>
          </form>

        @else
          <div style="text-align:center;padding:20px 0;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">🔒</div>
            <p style="font-weight:600">{{ __('listing.unavailable') }}</p>
          </div>
        @endif

      </div>
    </div>
  </div>
</div>
@endsection
