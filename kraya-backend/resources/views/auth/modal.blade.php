{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/auth/modal.blade.php
  Description : Modal d'authentification (login + register dans une seule modale JS)
--}}
<div id="auth-modal" onclick="if(event.target===this) closeAuth()">
  <div class="modal-box">
    <div id="auth-content">
      {{-- Contenu injecté dynamiquement par auth.js --}}
    </div>
  </div>
</div>
