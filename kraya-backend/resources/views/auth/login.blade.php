{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/auth/login.blade.php
  Description : Page de connexion
--}}
@extends('layouts.app')

@section('title', __('auth.loginTitle'))

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:calc(100vh - 64px);padding:40px 20px">
  <div class="modal-box" style="position:static;width:420px;max-width:100%">

    {{-- Logo --}}
    <div style="margin-bottom:28px">
      <div style="width:48px;height:48px;border-radius:14px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:22px;margin-bottom:16px">K</div>
      <h2 style="font-size:24px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:5px">
        {{ __('auth.loginTitle') }}
      </h2>
      <p style="color:var(--text-muted);font-size:14px">{{ __('app.name') }} — {{ __('app.tagline') }}</p>
    </div>

    @if($errors->any())
      <div style="background:#fee2e2;border-radius:10px;padding:12px 16px;margin-bottom:20px;color:#991b1b;font-size:14px">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:16px">
      @csrf

      <div>
        <label class="flabel">{{ __('auth.email') }}</label>
        <input type="email" name="email" value="{{ old('email','student@kraya.ma') }}"
               placeholder="email@exemple.com" required autofocus/>
      </div>

      <div>
        <label class="flabel">{{ __('auth.password') }}</label>
        <input type="password" name="password" placeholder="••••••••" required/>
      </div>

      <button type="submit" class="btn btn-primary" style="justify-content:center;width:100%">
        {{ __('auth.login') }}
      </button>

      <div style="text-align:center;font-size:13px;color:var(--text-muted)">
        {{ __('auth.orRegister') }}
        <a href="{{ route('register') }}" style="color:var(--primary);font-weight:700;text-decoration:none">
          {{ __('nav.register') }}
        </a>
      </div>
    </form>

    {{-- Accès démo --}}
    <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:8px">
      <p style="text-align:center;font-size:12px;color:var(--text-muted);margin-bottom:12px">{{ __('auth.demo') }}</p>
      <div class="demo-grid">
        <a href="{{ route('demo.login', 'student') }}" class="demo-btn">
          <div style="font-size:18px;margin-bottom:2px">🎓</div> student
        </a>
        <a href="{{ route('demo.login', 'owner') }}" class="demo-btn">
          <div style="font-size:18px;margin-bottom:2px">🏠</div> owner
        </a>
        <a href="{{ route('demo.login', 'admin') }}" class="demo-btn">
          <div style="font-size:18px;margin-bottom:2px">👑</div> admin
        </a>
      </div>
    </div>

  </div>
</div>
@endsection
