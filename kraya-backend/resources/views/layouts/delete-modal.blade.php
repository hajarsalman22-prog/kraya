{{--
  KRAYA — Plateforme Colocation Étudiante
  Fichier : resources/views/layouts/delete-modal.blade.php
  Description : Modal de confirmation de suppression de données (paramètres)
--}}
<div id="delete-modal" onclick="if(event.target===this) closeDeleteModal()">
  <div class="modal-box">
    <div id="delete-content">
      <div style="text-align:center;margin-bottom:16px;font-size:48px">⚠️</div>
      <h3 style="text-align:center;font-size:20px;font-weight:800;color:var(--text);margin-bottom:12px">
        {{ __('settings.data.confirmTitle') }}
      </h3>
      <p style="text-align:center;color:var(--text-muted);font-size:14px;line-height:1.6;margin-bottom:24px">
        {{ __('settings.data.confirmDesc') }}
      </p>
      <div style="margin-bottom:20px">
        <label class="flabel">{{ __('settings.data.passLabel') }}</label>
        <input type="password" id="del-pass" placeholder="••••••••"/>
        <p style="margin-top:6px;font-size:12px;color:var(--text-muted)">
          {{ __('settings.data.tip') }}
        </p>
      </div>
      <div style="display:flex;gap:12px;justify-content:flex-end">
        <button class="btn btn-ghost" onclick="closeDeleteModal()">
          {{ __('settings.data.cancel') }}
        </button>
        <button class="btn btn-danger" onclick="confirmDelete()">
          🗑️ {{ __('settings.data.confirmBtn') }}
        </button>
      </div>
    </div>
  </div>
</div>
