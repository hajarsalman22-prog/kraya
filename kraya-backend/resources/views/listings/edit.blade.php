{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/listings/edit.blade.php
  Description : Formulaire de modification d'une annonce existante
--}}
@extends('layouts.app')

@section('title', __('addListing.editTitle'))

@section('content')
<div class="add-wrap">
  <div class="add-inner">
    <h1 style="font-size:26px;font-weight:800;color:var(--text);font-family:var(--font-serif);margin-bottom:28px">
      ✏️ {{ __('addListing.editTitle') }}
    </h1>

    @include('listings._form', [
      'listing' => $listing,
      'action'  => route('listings.update', $listing),
      'method'  => 'PUT'
    ])
  </div>
</div>
@endsection
