// src/pages/SettingsPage.jsx
import React, { useState } from 'react';
import { useApp  } from '../context/AppContext.jsx';
import settingsApi from '../api/settingsApi.js';

export default function SettingsPage() {
  const { theme, setTheme, primaryColor, setPrimary, lang, setLang,
          notifSound, setSound, playSound, logo, setLogo,
          showToast, COLOR_PRESETS } = useApp();

  const [onglet, setOnglet] = useState('securite');
  const [pw, setPw]         = useState({ current_password:'', password:'', password_confirmation:'' });
  const [pwErr, setPwErr]   = useState({});
  const [saving, setSaving] = useState(false);

  const ONGLETS = [
    ['securite',      '🔒','Sécurité'],
    ['apparence',     '🎨','Apparence'],
    ['notifications', '🔔','Notifications'],
    ['donnees',       '💾','Données'],
  ];

  async function updatePassword(e) {
    e.preventDefault(); setSaving(true); setPwErr({});
    try {
      await settingsApi.updatePassword(pw);
      showToast('Mot de passe mis à jour !');
      setPw({ current_password:'', password:'', password_confirmation:'' });
    } catch (err) {
      setPwErr(err.response?.data?.errors || {});
      showToast('Erreur.','error');
    } finally { setSaving(false); }
  }

  async function handleColor(c) {
    setPrimary(c);
    try { await settingsApi.updateColor(c); } catch (_) {}
  }

  async function handleLogo(e) {
    const file = e.target.files[0]; if (!file) return;
    try {
      const res = await settingsApi.uploadLogo(file);
      setLogo(res.data.logo_url);
      showToast('Logo mis à jour !');
    } catch { showToast('Erreur.','error'); }
  }

  async function removeLogo() {
    try {
      await settingsApi.removeLogo();
      setLogo(null);
      showToast('Logo supprimé.');
    } catch { showToast('Erreur.','error'); }
  }

  return (
    <>
      <h1 style={{ fontFamily:'var(--font-titre)', fontSize:30, fontWeight:800, marginBottom:28 }}>
        🔧 Paramètres
      </h1>

      <div className="settings-layout">

        {/* Sidebar */}
        <div className="card settings-sidebar">
          {ONGLETS.map(([id, ic, lb]) => (
            <button key={id} className={`settings-tab-btn ${onglet===id?'active':''}`} onClick={() => setOnglet(id)}>
              {ic} {lb}
            </button>
          ))}
        </div>

        {/* Contenu */}
        <div className="card settings-content">

          {/* ── SÉCURITÉ ── */}
          {onglet === 'securite' && (
            <div className="settings-section">
              <div className="settings-section-title">🔒 Changer le mot de passe</div>
              <form onSubmit={updatePassword} style={{ display:'flex', flexDirection:'column', gap:16, maxWidth:420 }}>
                {[['current_password','Mot de passe actuel'],['password','Nouveau mot de passe'],['password_confirmation','Confirmer']].map(([k,lb]) => (
                  <div key={k} className="form-group">
                    <label className="form-label">{lb}</label>
                    <input type="password" className={`form-input ${pwErr[k]?'error':''}`}
                           value={pw[k]} onChange={e => setPw(p => ({...p,[k]:e.target.value}))}
                           placeholder="••••••••" />
                    {pwErr[k] && <span className="field-error">{pwErr[k][0]}</span>}
                  </div>
                ))}
                <button type="submit" className="btn btn-primary" disabled={saving}>
                  💾 {saving ? 'Enregistrement...' : 'Mettre à jour'}
                </button>
              </form>
            </div>
          )}

          {/* ── APPARENCE ── */}
          {onglet === 'apparence' && (
            <>
              <div className="settings-section">
                <div className="settings-section-title">🌐 Langue</div>
                <div style={{ display:'flex', gap:10 }}>
                  {[['fr','🇫🇷 Français'],['en','🇬🇧 English'],['ar','🇲🇦 العربية']].map(([c,lb]) => (
                    <button key={c} className={`btn ${lang===c?'btn-primary':'btn-ghost'}`}
                            onClick={async () => { setLang(c); try { await settingsApi.updateLang(c); } catch(_){} }}>
                      {lb}
                    </button>
                  ))}
                </div>
              </div>

              <div className="settings-section">
                <div className="settings-section-title">☀️ Thème</div>
                <div style={{ display:'flex', gap:10 }}>
                  {[['light','Clair ☀️'],['dark','Sombre 🌙'],['auto','Auto 🔄']].map(([v,lb]) => (
                    <button key={v} className={`btn ${theme===v?'btn-primary':'btn-ghost'}`}
                            onClick={async () => { setTheme(v); try { await settingsApi.updateTheme(v); } catch(_){} }}>
                      {lb}
                    </button>
                  ))}
                </div>
              </div>

              <div className="settings-section">
                <div className="settings-section-title">🎨 Couleur principale</div>
                <div className="couleur-picker" style={{ marginBottom:16 }}>
                  {COLOR_PRESETS.map(p => (
                    <div key={p.value}
                         className={`couleur-dot ${primaryColor===p.value?'active':''}`}
                         style={{ background:p.value }} title={p.name}
                         onClick={() => handleColor(p.value)} />
                  ))}
                </div>
                <div style={{ display:'flex', alignItems:'center', gap:14 }}>
                  <input type="color" value={primaryColor} onChange={e => handleColor(e.target.value)}
                         style={{ width:52, height:38, borderRadius:8, padding:3, cursor:'pointer', border:'1.5px solid var(--border)' }} />
                  <div style={{ padding:'10px 20px', borderRadius:10, background:primaryColor, color:'#fff', fontWeight:700 }}>KRAYA</div>
                </div>
              </div>

              <div className="settings-section">
                <div className="settings-section-title">🖼️ Logo</div>
                <div style={{ display:'flex', alignItems:'center', gap:16 }}>
                  <div style={{ width:64, height:64, borderRadius:14, background:'var(--primary)', display:'flex', alignItems:'center', justifyContent:'center', color:'#fff', fontWeight:900, fontSize:28, overflow:'hidden', border:'1.5px solid var(--border)' }}>
                    {logo ? <img src={logo} alt="logo" style={{ width:'100%', height:'100%', objectFit:'cover' }} /> : 'K'}
                  </div>
                  <div style={{ display:'flex', flexDirection:'column', gap:8 }}>
                    <label className="btn btn-outline btn-sm" style={{ cursor:'pointer' }}>
                      📁 Télécharger
                      <input type="file" accept="image/*" style={{ display:'none' }} onChange={handleLogo} />
                    </label>
                    {logo && <button className="btn btn-danger btn-sm" onClick={removeLogo}>🗑️ Supprimer</button>}
                  </div>
                </div>
              </div>
            </>
          )}

          {/* ── NOTIFICATIONS ── */}
          {onglet === 'notifications' && (
            <div className="settings-section">
              <div className="settings-section-title">🔔 Sonnerie de notification</div>
              <div style={{ display:'flex', gap:10, flexWrap:'wrap', marginBottom:16 }}>
                {[['default','🎵 Défaut'],['chime','🔔 Carillon'],['bell','🔕 Cloche'],['pop','💬 Pop'],['none','🔇 Aucune']].map(([k,lb]) => (
                  <button key={k}
                          className={`btn ${notifSound===k?'btn-primary':'btn-ghost'}`}
                          onClick={async () => { setSound(k); try { await settingsApi.updateSound(k); } catch(_){} }}>
                    {lb}
                  </button>
                ))}
              </div>
              <button className="btn btn-outline" onClick={playSound}>▶️ Tester le son</button>
            </div>
          )}

          {/* ── DONNÉES ── */}
          {onglet === 'donnees' && (
            <div className="settings-section">
              <div className="settings-section-title">🗑️ Gestion des données</div>
              <div style={{ background:'var(--danger-faded)', border:'1px solid rgba(239,68,68,.3)', borderRadius:12, padding:'16px 20px', marginBottom:16 }}>
                <p style={{ color:'var(--danger)', fontSize:14, fontWeight:500 }}>
                  ⚠️ Cette action est irréversible. Toutes vos données seront supprimées définitivement.
                </p>
              </div>
              <button className="btn btn-danger" onClick={() => showToast('Fonctionnalité disponible en production.','error')}>
                🗑️ Supprimer mes données
              </button>
            </div>
          )}

        </div>
      </div>
    </>
  );
}
