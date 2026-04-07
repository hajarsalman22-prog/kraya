// src/pages/AdminPage.jsx
import React, { useState } from 'react';
import { useAdmin } from '../hooks/useAdmin.js';
import { useApp  } from '../context/AppContext.jsx';
import Badge from '../components/ui/Badge.jsx';

const STATUT_FR = { active:'Actif', banned:'Banni', pending:'En attente', approved:'Approuvé', rejected:'Rejeté' };

export default function AdminPage() {
  const { showToast } = useApp();
  const [onglet, setOnglet] = useState('stats');
  const { stats, users, annonces, reservations, loading, toggleBan, supprimerAnnonce, updateReservation } = useAdmin();

  async function handleToggleBan(id) {
    await toggleBan(id);
    showToast('Statut utilisateur mis à jour.');
  }

  async function handleDeleteAnnonce(id) {
    if (!window.confirm('Supprimer cette annonce ?')) return;
    await supprimerAnnonce(id);
    showToast('Annonce supprimée.');
  }

  async function handleUpdateRes(id, statut) {
    await updateReservation(id, statut);
    showToast('Réservation mise à jour.');
  }

  if (loading) return <div className="loader">Chargement...</div>;

  return (
    <>
      <h1 style={{ fontFamily:'var(--font-titre)', fontSize:30, fontWeight:800, marginBottom:28 }}>
        ⚙️ Administration
      </h1>

      {/* Onglets */}
      <div className="tab-row">
        {[['stats','📊 Statistiques'],['users','👥 Utilisateurs'],['annonces','🏠 Annonces'],['reservations','📋 Réservations']].map(([k,v]) => (
          <button key={k} className={`tab-btn ${onglet===k?'active':''}`} onClick={() => setOnglet(k)}>{v}</button>
        ))}
      </div>

      {/* ══ STATS ══ */}
      {onglet === 'stats' && (
        <div className="admin-stats">
          {[
            { icone:'👥', libelle:'Utilisateurs',  valeur:stats.users,        couleur:'#0EA5E9' },
            { icone:'🏠', libelle:'Annonces',       valeur:stats.annonces,     couleur:'#10B981' },
            { icone:'📋', libelle:'Réservations',   valeur:stats.reservations, couleur:'#8B5CF6' },
            { icone:'⏳', libelle:'En attente',     valeur:stats.pending,      couleur:'#F59E0B' },
          ].map((s, i) => (
            <div key={i} className="card admin-stat-card">
              <div className="admin-stat-icon">{s.icone}</div>
              <div className="admin-stat-n" style={{ color: s.couleur }}>{s.valeur ?? 0}</div>
              <div className="admin-stat-l">{s.libelle}</div>
            </div>
          ))}
        </div>
      )}

      {/* ══ UTILISATEURS ══ */}
      {onglet === 'users' && (
        <div className="card table-wrap">
          <table>
            <thead>
              <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr>
            </thead>
            <tbody>
              {users.map(u => (
                <tr key={u.id}>
                  <td>
                    <div className="user-td">
                      <div className="avatar">{u.name?.charAt(0)?.toUpperCase()}</div>
                      {u.name}
                    </div>
                  </td>
                  <td style={{ color:'var(--text-muted)' }}>{u.email}</td>
                  <td><Badge texte={u.role} type="primary" /></td>
                  <td><Badge texte={STATUT_FR[u.status] ?? u.status} /></td>
                  <td style={{ color:'var(--text-muted)' }}>{u.created_at}</td>
                  <td>
                    {u.role !== 'admin' && (
                      <button
                        className={`btn btn-sm ${u.status==='banned'?'btn-success':'btn-danger'}`}
                        onClick={() => handleToggleBan(u.id)}
                      >
                        {u.status === 'banned' ? 'Débannir' : 'Bannir'}
                      </button>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {/* ══ ANNONCES ══ */}
      {onglet === 'annonces' && (
        <div className="card table-wrap">
          <table>
            <thead>
              <tr><th>Titre</th><th>Ville</th><th>Prix</th><th>Type</th><th>Disponible</th><th>Actions</th></tr>
            </thead>
            <tbody>
              {annonces.map(a => (
                <tr key={a.id}>
                  <td style={{ fontWeight:600 }}>{a.titre}</td>
                  <td style={{ color:'var(--text-muted)' }}>📍 {a.ville}</td>
                  <td style={{ color:'var(--primary)', fontWeight:700 }}>{Number(a.prix).toLocaleString('fr-FR')} MAD</td>
                  <td><Badge texte={a.type} type="primary" /></td>
                  <td><Badge texte={a.disponible ? 'Oui' : 'Non'} type={a.disponible ? 'success' : 'muted'} /></td>
                  <td>
                    <button className="btn btn-sm btn-danger" onClick={() => handleDeleteAnnonce(a.id)}>🗑️ Supprimer</button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {/* ══ RÉSERVATIONS ══ */}
      {onglet === 'reservations' && (
        <div className="card table-wrap">
          <table>
            <thead>
              <tr><th>Utilisateur</th><th>Annonce</th><th>Date</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
              {reservations.map(r => (
                <tr key={r.id}>
                  <td style={{ fontWeight:600 }}>{r.user?.name ?? '—'}</td>
                  <td style={{ color:'var(--text-muted)' }}>{r.annonce?.titre ?? '—'}</td>
                  <td style={{ color:'var(--text-muted)' }}>{r.date}</td>
                  <td><Badge texte={STATUT_FR[r.statut] ?? r.statut} /></td>
                  <td>
                    {r.statut === 'pending' && (
                      <div style={{ display:'flex', gap:6 }}>
                        <button className="btn btn-sm btn-success" onClick={() => handleUpdateRes(r.id,'approved')}>✓</button>
                        <button className="btn btn-sm btn-danger"  onClick={() => handleUpdateRes(r.id,'rejected')}>✗</button>
                      </div>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </>
  );
}
