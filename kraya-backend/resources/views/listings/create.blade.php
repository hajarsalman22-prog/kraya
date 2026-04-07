{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/listings/create.blade.php
  Description : Formulaire d'ajout d'une nouvelle annonce
--}}
@extends('layouts.app')

@section('title', __('addListing.title'))

@section('content')
<div class="add-wrap">
  <div class="add-inner">
    <h1 style="font-size:26px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:28px">
      {{ __('addListing.title') }}
    </h1>

    @include('listings._form', ['listing' => null, 'action' => route('listings.store'), 'method' => 'POST'])
  </div>
</div>
@endsection
