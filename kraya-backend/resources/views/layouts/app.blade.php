{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/layouts/app.blade.php
  Description : Layout principal (HTML, head, navbar, footer, modals, toast)
--}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>KRAYA — @yield('title', 'Plateforme Colocation Étudiante')</title>

  {{-- Google Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Noto+Sans+Arabic:wght@400;600;700;800&display=swap" rel="stylesheet"/>

  {{-- CSS global --}}
  <link rel="stylesheet" href="{{ asset('css/app.css') }}"/>

  @stack('styles')
</head>
<body id="app-body">

  {{-- ══════════════ NAVBAR ══════════════ --}}
  @include('layouts.navbar')

  {{-- ══════════════ CONTENU PRINCIPAL ══════════════ --}}
  <main id="main-content">
    @yield('content')
  </main>

  {{-- ══════════════ MODALS ══════════════ --}}
  @include('auth.modal')
  @include('layouts.delete-modal')

  {{-- ══════════════ TOAST ══════════════ --}}
  <div id="toast" role="alert" aria-live="polite"></div>

  {{-- JS global --}}
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/translations.js') }}"></script>

  @stack('scripts')
</body>
</html>
