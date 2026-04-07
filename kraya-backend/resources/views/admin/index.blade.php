{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/admin/index.blade.php
  Description : Panneau d'administration (stats, utilisateurs, annonces, réservations)
--}}
@extends('layouts.app')

@section('title', __('admin.title'))

@section('content')
<div class="admin-wrap">

  <h1 style="font-size:28px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:28px">
    ⚙️ {{ __('admin.title') }}
  </h1>

  {{-- ══ ONGLETS ══ --}}
  <div class="tab-row" style="margin-bottom:24px">
    @foreach(['stats' => __('admin.tabs.stats'), 'users' => __('admin.tabs.users'), 'listings' => __('admin.tabs.listings'), 'reservations' => __('admin.tabs.reservations')] as $key => $label)
      <a href="{{ route('admin.index', ['tab' => $key]) }}"
         class="tab-btn {{ $tab === $key ? 'active' : '' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  {{-- ══════ STATISTIQUES ══════ --}}
  @if($tab === 'stats')
    <div class="admin-stats">
      @foreach([
        ['icon'=>'👥','label'=>__('admin.stats.users'),        'value'=>$stats['users'],        'color'=>'#0EA5E9'],
        ['icon'=>'🏠','label'=>__('admin.stats.listings'),     'value'=>$stats['listings'],     'color'=>'#10B981'],
        ['icon'=>'📋','label'=>__('admin.stats.reservations'), 'value'=>$stats['reservations'], 'color'=>'#8B5CF6'],
        ['icon'=>'⏳','label'=>__('admin.stats.pending'),      'value'=>$stats['pending'],      'color'=>'#F59E0B'],
      ] as $stat)
        <div class="card admin-stat-card">
          <div class="admin-stat-icon">{{ $stat['icon'] }}</div>
          <div class="admin-stat-n" style="color:{{ $stat['color'] }}">{{ $stat['value'] }}</div>
          <div class="admin-stat-l">{{ $stat['label'] }}</div>
        </div>
      @endforeach
    </div>
  @endif

  {{-- ══════ UTILISATEURS ══════ --}}
  @if($tab === 'users')
    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $user)
              @php
                $statusMap = ['active'=>'success','banned'=>'danger'];
                $badgeType = $statusMap[$user->status] ?? 'warning';
              @endphp
              <tr>
                <td>
                  <div class="user-td">
                    <div class="avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
                    {{ $user->name }}
                  </div>
                </td>
                <td style="color:var(--text-muted)">{{ $user->email }}</td>
                <td><span class="badge badge-primary">{{ $user->role }}</span></td>
                <td>
                  <span class="badge badge-{{ $badgeType }}">
                    {{ __('admin.status.' . $user->status) }}
                  </span>
                </td>
                <td style="color:var(--text-muted)">{{ $user->created_at->format('Y-m-d') }}</td>
                <td>
                  @if($user->role !== 'admin')
                    <form method="POST" action="{{ route('admin.users.toggle-ban', $user) }}">
                      @csrf @method('PATCH')
                      <button type="submit"
                              class="btn btn-sm {{ $user->status === 'banned' ? 'btn-success' : 'btn-danger' }}">
                        {{ $user->status === 'banned' ? __('admin.actions.unban') : __('admin.actions.ban') }}
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  {{-- ══════ ANNONCES ══════ --}}
  @if($tab === 'listings')
    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Titre</th><th>Ville</th><th>Prix</th><th>Type</th><th>Disponible</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($listings as $listing)
              <tr>
                <td style="font-weight:600">{{ $listing->title }}</td>
                <td style="color:var(--text-muted)">📍 {{ $listing->city }}</td>
                <td style="color:var(--primary);font-weight:700">{{ number_format($listing->price,0,',',' ') }} MAD</td>
                <td><span class="badge badge-primary">{{ $listing->type }}</span></td>
                <td>
                  <span class="badge badge-{{ $listing->available ? 'success' : 'muted' }}">
                    {{ $listing->available ? 'Oui' : 'Non' }}
                  </span>
                </td>
                <td>
                  <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                        onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                      🗑️ {{ __('admin.actions.del') }}
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  {{-- ══════ RÉSERVATIONS ══════ --}}
  @if($tab === 'reservations')
    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Utilisateur</th><th>Annonce</th><th>Date</th><th>Statut</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($reservations as $res)
              @php
                $statusMap = ['approved'=>'success','rejected'=>'danger','pending'=>'warning'];
                $badgeType = $statusMap[$res->status] ?? 'warning';
              @endphp
              <tr>
                <td style="font-weight:600">{{ $res->user->name ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $res->listing->title ?? '—' }}</td>
                <td style="color:var(--text-muted)">{{ $res->date }}</td>
                <td>
                  <span class="badge badge-{{ $badgeType }}">
                    {{ __('admin.status.' . $res->status) }}
                  </span>
                </td>
                <td>
                  @if($res->status === 'pending')
                    <div style="display:flex;gap:6px">
                      <form method="POST" action="{{ route('admin.reservations.update', $res) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="approved"/>
                        <button type="submit" class="btn btn-success btn-sm">✓</button>
                      </form>
                      <form method="POST" action="{{ route('admin.reservations.update', $res) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="rejected"/>
                        <button type="submit" class="btn btn-danger btn-sm">✗</button>
                      </form>
                    </div>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

</div>
@endsection
