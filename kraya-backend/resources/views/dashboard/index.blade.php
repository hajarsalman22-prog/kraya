{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/dashboard/index.blade.php
  Description : Tableau de bord utilisateur (mes annonces, mes réservations)
--}}
@extends('layouts.app')

@section('title', __('nav.dashboard'))

@section('content')
<div class="dash-wrap">

  {{-- En-tête --}}
  <div style="margin-bottom:28px">
    <h1 style="font-size:28px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:4px">
      {{ __('dash.welcome') }} {{ explode(' ', auth()->user()->name)[0] }} 👋
    </h1>
    <p style="color:var(--text-muted);font-size:14px">
      {{ __('app.name') }} — {{ __('app.tagline') }}
    </p>
  </div>

  {{-- Onglets --}}
  <div class="tab-row">
    <a href="{{ route('dashboard', ['tab' => 'listings']) }}"
       class="tab-btn {{ $tab === 'listings' ? 'active' : '' }}">
      🏠 {{ __('dash.myListings') }}
    </a>
    <a href="{{ route('dashboard', ['tab' => 'reservations']) }}"
       class="tab-btn {{ $tab === 'reservations' ? 'active' : '' }}">
      📋 {{ __('dash.myRes') }}
    </a>
  </div>

  {{-- ════ ONGLET : MES ANNONCES ════ --}}
  @if($tab === 'listings')

    @if(in_array(auth()->user()->role, ['owner','admin']))
      <div style="display:flex;justify-content:flex-end;margin-bottom:16px">
        <a href="{{ route('listings.create') }}" class="btn btn-primary">
          ✚ {{ __('dash.addListing') }}
        </a>
      </div>
    @endif

    @if($myListings->isEmpty())
      <div class="empty-state">{{ __('dash.noListings') }}</div>
    @else
      <div class="dash-grid">
        @foreach($myListings as $listing)
          <div class="card">
            <div class="dash-card-thumb"
                 style="background:linear-gradient(135deg,{{ $listing->color }}cc,{{ $listing->color }}66)">
              {{ $listing->typeIcon() }}
            </div>
            <div class="dash-card-body">
              <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:6px">
                {{ $listing->title }}
              </div>
              <div style="color:var(--text-muted);font-size:13px;margin-bottom:4px">
                📍 {{ $listing->city }} — {{ number_format($listing->price, 0, ',', ' ') }} MAD/mois
              </div>
              <div class="dash-card-actions">
                <a href="{{ route('listings.edit', $listing) }}" class="btn btn-outline btn-sm">
                  ✏️ {{ __('dash.edit') }}
                </a>
                <form method="POST" action="{{ route('listings.destroy', $listing) }}"
                      onsubmit="return confirm('Supprimer cette annonce ?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    🗑️ {{ __('dash.delete') }}
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

  {{-- ════ ONGLET : MES RÉSERVATIONS ════ --}}
  @else

    @if($myReservations->isEmpty())
      <div class="empty-state">{{ __('dash.noRes') }}</div>
    @else
      <div style="display:flex;flex-direction:column;gap:14px">
        @foreach($myReservations as $reservation)
          @php
            $statusMap = ['approved'=>'success','rejected'=>'danger','pending'=>'warning'];
            $badgeType = $statusMap[$reservation->status] ?? 'warning';
          @endphp
          <div class="card" style="padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
              <div>
                <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px">
                  {{ $reservation->listing->title ?? '—' }}
                </div>
                <div style="color:var(--text-muted);font-size:13px;margin-bottom:6px">
                  📅 {{ $reservation->date }}
                </div>
                <div style="color:var(--text-muted);font-size:13px;font-style:italic">
                  "{{ $reservation->message }}"
                </div>
              </div>
              <span class="badge badge-{{ $badgeType }}">
                {{ __('admin.status.' . $reservation->status) }}
              </span>
            </div>
          </div>
        @endforeach
      </div>
    @endif

  @endif

</div>
@endsection
