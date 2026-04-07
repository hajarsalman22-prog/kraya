{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/settings/index.blade.php
  Description : Page paramètres (Sécurité, Apparence, Notifications, Données)
--}}
@extends('layouts.app')

@section('title', __('settings.title'))

@section('content')
<div class="settings-wrap">

  <h1 style="font-size:28px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:28px">
    🔧 {{ __('settings.title') }}
  </h1>

  <div class="settings-grid">

    {{-- ══ SIDEBAR ══ --}}
    <div class="card settings-sidebar">
      @foreach([
        ['security',      '🔒', __('settings.tabs.security')],
        ['appearance',    '🎨', __('settings.tabs.appearance')],
        ['notifications', '🔔', __('settings.tabs.notifications')],
        ['data',          '💾', __('settings.tabs.data')],
      ] as [$id, $icon, $label])
        <a href="{{ route('settings.index', ['tab' => $id]) }}"
           class="settings-tab-btn {{ $tab === $id ? 'active' : '' }}">
          {{ $icon }} {{ $label }}
        </a>
      @endforeach
    </div>

    {{-- ══ CONTENU ══ --}}
    <div class="card settings-content">

      @if(session('success'))
        <div style="background:#dcfce7;border-radius:10px;padding:12px 16px;margin-bottom:20px;color:#15803d;font-weight:600">
          ✓ {{ session('success') }}
        </div>
      @endif

      {{-- ════ SÉCURITÉ ════ --}}
      @if($tab === 'security')
        <div class="settings-section">
          <div class="settings-section-title">🔒 {{ __('settings.security.title') }}</div>
          <form method="POST" action="{{ route('settings.password') }}"
                style="display:flex;flex-direction:column;gap:18px;max-width:420px">
            @csrf @method('PATCH')

            <div>
              <label class="flabel">{{ __('settings.security.cur') }}</label>
              <input type="password" name="current_password" placeholder="••••••••" required/>
              @error('current_password') <p style="color:var(--danger);font-size:12px;margin-top:5px">{{ $message }}</p> @enderror
            </div>
            <div>
              <label class="flabel">{{ __('settings.security.new_') }}</label>
              <input type="password" name="password" placeholder="••••••••" required/>
              @error('password') <p style="color:var(--danger);font-size:12px;margin-top:5px">{{ $message }}</p> @enderror
            </div>
            <div>
              <label class="flabel">{{ __('settings.security.conf') }}</label>
              <input type="password" name="password_confirmation" placeholder="••••••••" required/>
            </div>
            <div>
              <button type="submit" class="btn btn-primary">
                💾 {{ __('settings.security.btn') }}
              </button>
            </div>
          </form>
        </div>
      @endif

      {{-- ════ APPARENCE ════ --}}
      @if($tab === 'appearance')
        {{-- Langue --}}
        <div class="settings-section">
          <div class="settings-section-title">🌐 {{ __('settings.appearance.langTitle') }}</div>
          <div class="lang-grid">
            @foreach(['fr'=>'🇫🇷 Français','en'=>'🇬🇧 English','ar'=>'🇲🇦 العربية'] as $code => $label)
              <form method="POST" action="{{ route('settings.language') }}">
                @csrf
                <input type="hidden" name="lang" value="{{ $code }}"/>
                <button type="submit" class="lang-btn {{ app()->getLocale() === $code ? 'active' : '' }}">
                  {{ $label }}
                </button>
              </form>
            @endforeach
          </div>
        </div>

        {{-- Thème --}}
        <div class="settings-section">
          <div class="settings-section-title">☀️ {{ __('settings.appearance.themeTitle') }}</div>
          <div class="theme-grid">
            @foreach([
              ['light', __('settings.appearance.light')],
              ['dark',  __('settings.appearance.dark')],
              ['auto',  __('settings.appearance.auto')],
            ] as [$value, $label])
              <form method="POST" action="{{ route('settings.theme') }}">
                @csrf
                <input type="hidden" name="theme" value="{{ $value }}"/>
                <button type="submit" class="theme-btn {{ session('theme','light') === $value ? 'active' : '' }}">
                  {{ $label }}
                </button>
              </form>
            @endforeach
          </div>
        </div>

        {{-- Couleur principale --}}
        <div class="settings-section">
          <div class="settings-section-title">🎨 {{ __('settings.appearance.colorTitle') }}</div>
          <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px">{{ __('settings.appearance.presets') }}</p>
          <div class="preset-colors">
            @foreach($colorPresets as $preset)
              <form method="POST" action="{{ route('settings.color') }}" style="display:inline">
                @csrf
                <input type="hidden" name="color" value="{{ $preset['value'] }}"/>
                <button type="submit"
                        class="preset-btn {{ session('primary_color','#0EA5E9') === $preset['value'] ? 'active' : '' }}"
                        style="background:{{ $preset['value'] }}"
                        title="{{ $preset['name'] }}">
                </button>
              </form>
            @endforeach
          </div>
          <div style="display:flex;align-items:center;gap:14px">
            <form method="POST" action="{{ route('settings.color') }}">
              @csrf
              <label class="flabel">Couleur personnalisée</label>
              <input type="color" name="color"
                     value="{{ session('primary_color','#0EA5E9') }}"
                     onchange="this.form.submit()"
                     style="width:60px;height:40px;border-radius:10px;padding:3px;cursor:pointer;border:1.5px solid var(--border)"/>
            </form>
          </div>
        </div>

        {{-- Logo --}}
        <div class="settings-section">
          <div class="settings-section-title">🖼️ {{ __('settings.appearance.logoTitle') }}</div>
          <div class="logo-preview">
            <div class="logo-box">
              @if(session('logo'))
                <img src="{{ session('logo') }}" alt="Logo"/>
              @else
                <span>K</span>
              @endif
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
              <form method="POST" action="{{ route('settings.logo') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="logo" accept="image/*" id="logo-file"
                       style="display:none" onchange="this.form.submit()"/>
                <button type="button" class="btn btn-outline btn-sm"
                        onclick="document.getElementById('logo-file').click()">
                  📁 {{ __('settings.appearance.uploadLogo') }}
                </button>
              </form>
              @if(session('logo'))
                <form method="POST" action="{{ route('settings.logo.remove') }}">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    🗑️ {{ __('settings.appearance.removeLogo') }}
                  </button>
                </form>
              @endif
            </div>
          </div>
        </div>
      @endif

      {{-- ════ NOTIFICATIONS ════ --}}
      @if($tab === 'notifications')
        <div class="settings-section">
          <div class="settings-section-title">🔔 {{ __('settings.notifications.title') }}</div>
          <label class="flabel">{{ __('settings.notifications.current') }}</label>
          <div class="sound-grid">
            @foreach([
              ['default','🎵'],['chime','🔔'],['bell','🔕'],['pop','💬'],['none','🔇']
            ] as [$key, $icon])
              <form method="POST" action="{{ route('settings.sound') }}">
                @csrf
                <input type="hidden" name="sound" value="{{ $key }}"/>
                <button type="submit"
                        class="sound-btn {{ session('notif_sound','default') === $key ? 'active' : '' }}">
                  {{ $icon }} {{ __('settings.notifications.sounds.' . $key) }}
                </button>
              </form>
            @endforeach
          </div>
          <div style="display:flex;gap:12px;align-items:center;margin-top:12px">
            <button class="btn btn-outline" onclick="playSound()">▶️ {{ __('settings.notifications.test') }}</button>
          </div>
        </div>
      @endif

      {{-- ════ DONNÉES ════ --}}
      @if($tab === 'data')
        {{-- Récupérer --}}
        <div class="settings-section">
          <div class="settings-section-title">🔄 {{ __('settings.data.recoverTitle') }}</div>
          <p style="font-size:14px;color:var(--text-muted);line-height:1.6;margin-bottom:16px">
            {{ __('settings.data.recoverDesc') }}
          </p>
          <form method="POST" action="{{ route('settings.data.recover') }}">
            @csrf
            <button type="submit" class="btn btn-outline">
              🔄 {{ __('settings.data.recoverBtn') }}
            </button>
          </form>
        </div>

        {{-- Supprimer --}}
        <div class="settings-section">
          <div class="settings-section-title">🗑️ {{ __('settings.data.deleteTitle') }}</div>
          <div class="danger-box">
            <p class="danger-text">⚠️ {{ __('settings.data.deleteDesc') }}</p>
          </div>
          <button class="btn btn-danger" onclick="openDeleteModal()">
            🗑️ {{ __('settings.data.deleteBtn') }}
          </button>
        </div>
      @endif

    </div>{{-- .settings-content --}}
  </div>{{-- .settings-grid --}}
</div>
@endsection

@push('scripts')
<script>
  function playSound() {
    const sound = '{{ session('notif_sound','default') }}';
    if (sound === 'none') return;
    try {
      const ctx = new (window.AudioContext || window.webkitAudioContext)();
      const osc = ctx.createOscillator(), gain = ctx.createGain();
      osc.connect(gain); gain.connect(ctx.destination);
      const freqs = {bell:880, chime:1047, pop:440, default:660};
      const types = {bell:'sine', chime:'triangle', pop:'square', default:'sine'};
      osc.frequency.value = freqs[sound] || 660;
      osc.type = types[sound] || 'sine';
      gain.gain.setValueAtTime(0.3, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.8);
      osc.start(); osc.stop(ctx.currentTime + 0.8);
    } catch(e) {}
  }
</script>
@endpush
