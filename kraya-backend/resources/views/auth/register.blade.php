{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/auth/register.blade.php
  Description : Page d'inscription (étudiant ou propriétaire)
--}}
@extends('layouts.app')

@section('title', __('auth.registerTitle'))

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:calc(100vh - 64px);padding:40px 20px">
  <div class="modal-box" style="position:static;width:420px;max-width:100%">

    <div style="margin-bottom:28px">
      <div style="width:48px;height:48px;border-radius:14px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:22px;margin-bottom:16px">K</div>
      <h2 style="font-size:24px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:5px">
        {{ __('auth.registerTitle') }}
      </h2>
      <p style="color:var(--text-muted);font-size:14px">{{ __('app.name') }} — {{ __('app.tagline') }}</p>
    </div>

    @if($errors->any())
      <div style="background:#fee2e2;border-radius:10px;padding:12px 16px;margin-bottom:20px;color:#991b1b;font-size:14px">
        <ul style="padding-left:16px;margin:0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}" style="display:flex;flex-direction:column;gap:16px">
      @csrf

      <div>
        <label class="flabel">{{ __('auth.name') }}</label>
        <input type="text" name="name" value="{{ old('name') }}"
               placeholder="Votre nom complet" required autofocus/>
      </div>

      <div>
        <label class="flabel">{{ __('auth.email') }}</label>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="email@exemple.com" required/>
      </div>

      <div>
        <label class="flabel">{{ __('auth.password') }}</label>
        <input type="password" name="password" placeholder="••••••••" required/>
      </div>

      <div>
        <label class="flabel">{{ __('auth.password_confirm') }}</label>
        <input type="password" name="password_confirmation" placeholder="••••••••" required/>
      </div>

      {{-- Rôle --}}
      <div>
        <label class="flabel">{{ __('auth.role') }}</label>
        <div class="role-grid">
          <label style="cursor:pointer">
            <input type="radio" name="role" value="student"
                   {{ old('role','student') === 'student' ? 'checked' : '' }} style="display:none"
                   onchange="updateRoleBtn()"/>
            <div class="role-btn {{ old('role','student') === 'student' ? 'active' : '' }}" id="role-student-btn"
                 onclick="document.querySelector('[value=student]').checked=true;updateRoleBtn()">
              🎓 {{ __('auth.student') }}
            </div>
          </label>
          <label style="cursor:pointer">
            <input type="radio" name="role" value="owner"
                   {{ old('role') === 'owner' ? 'checked' : '' }} style="display:none"
                   onchange="updateRoleBtn()"/>
            <div class="role-btn {{ old('role') === 'owner' ? 'active' : '' }}" id="role-owner-btn"
                 onclick="document.querySelector('[value=owner]').checked=true;updateRoleBtn()">
              🏠 {{ __('auth.owner') }}
            </div>
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="justify-content:center;width:100%">
        {{ __('auth.register') }}
      </button>

      <div style="text-align:center;font-size:13px;color:var(--text-muted)">
        {{ __('auth.orLogin') }}
        <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;text-decoration:none">
          {{ __('nav.login') }}
        </a>
      </div>
    </form>

  </div>
</div>
@endsection

@push('scripts')
<script>
  function updateRoleBtn() {
    const val = document.querySelector('[name=role]:checked')?.value;
    document.getElementById('role-student-btn').classList.toggle('active', val === 'student');
    document.getElementById('role-owner-btn').classList.toggle('active', val === 'owner');
  }
</script>
@endpush
