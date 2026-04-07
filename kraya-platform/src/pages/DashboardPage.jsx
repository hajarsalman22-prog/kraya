// src/pages/DashboardPage.jsx
import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useDashboard } from '../hooks/useDashboard.js';
import { useAuth } from '../context/AuthContext.jsx';
import { useApp  } from '../context/AppContext.jsx';
import Badge from '../components/ui/Badge.jsx';

const STATUT_FR = { approved:'Approuvé', rejected:'Rejeté', pending:'En attente' };

export default function DashboardPage() {
  const { user } = useAuth();
  const { showToast } = useApp();
  const navigate = useNavigate();
  const [onglet, setOnglet] = useState('annonces');
  const { mesAnnonces, mesReservations, loading, supprimerAnnonce } = useDashboard();

  async function handleDelete(id) {
    if (!window.confirm('Supprimer cette annonce ?')) return;
    try {
      await supprimerAnnonce(id);
      showToast('🗑️ Annonce supprimée.');
    } catch {
      showToast('Erreur lors de la suppression.', 'error');
    }
  }

  if (loading) return <div className="loader">Chargement...</div>;

  return (
    <>
      {/* En-tête */}
      <div style={{ marginBottom: 28 }}>
        <h1 className="dash-welcome-title">
          Bienvenue, {user?.name?.split(' ')[0]} 👋
        </h1>
        <p style={{ color: 'var(--text-muted)', fontSize: 14 }}>
          KRAYA — Votre plateforme de colocation étudiante
        </p>
      </div>

      {/* Onglets */}
      <div className="tab-row">
        <button className={`tab-btn ${onglet==='annonces'?     'active':''}`} onClick={() => setOnglet('annonces')}>
          🏠 Mes annonces ({mesAnnonces.length})
        </button>
        <button className={`tab-btn ${onglet==='reservations'?'active':''}`} onClick={() => setOnglet('reservations')}>
          📋 Mes réservations ({mesReservations.length})
        </button>
      </div>

      {/* ══ ANNONCES ══ */}
      {onglet === 'annonces' && (
        <>
          {['owner','admin'].includes(user?.role) && (
            <div style={{ display:'flex', justifyContent:'flex-end', marginBottom:16 }}>
              <Link to="/annonces/create" className="btn btn-primary">✚ Nouvelle annonce</Link>
            </div>
          )}

          {mesAnnonces.length === 0 ? (
            <div className="empty-state">
              <div className="empty-icon">🏠</div>
              <p>Vous n'avez aucune annonce publiée.</p>
              {['owner','admin'].includes(user?.role) && (
                <Link to="/annonces/create" className="btn btn-primary">Publier la première</Link>
              )}
            </div>
          ) : (
            <div className="dash-grid">
              {mesAnnonces.map(a => (
                <div key={a.id} className="card">
                  <div
                    className="dash-card-thumb"
                    style={{ background: `linear-gradient(135deg,${a.couleur}cc,${a.couleur}44)` }}
                  >
                    {a.type_icone || '🏠'}
                  </div>
                  <div className="dash-card-body">
                    <div style={{ fontWeight:700, marginBottom:4 }}>{a.titre}</div>
                    <div style={{ color:'var(--text-muted)', fontSize:13 }}>
                      📍 {a.ville} — {Number(a.prix).toLocaleString('fr-FR')} MAD/mois
                    </div>
                    <div className="dash-card-actions">
                      <button className="btn btn-sm btn-outline" onClick={() => navigate(`/annonces/${a.id}/edit`)}>
                        ✏️ Modifier
                      </button>
                      <button className="btn btn-sm btn-danger" onClick={() => handleDelete(a.id)}>
                        🗑️ Supprimer
                      </button>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </>
      )}

      {/* ══ RÉSERVATIONS ══ */}
      {onglet === 'reservations' && (
        mesReservations.length === 0 ? (
          <div className="empty-state">
            <div className="empty-icon">📋</div>
            <p>Aucune réservation pour le moment.</p>
          </div>
        ) : (
          <div style={{ display:'flex', flexDirection:'column', gap:14 }}>
            {mesReservations.map(r => (
              <div key={r.id} className="card" style={{ padding:20 }}>
                <div style={{ display:'flex', justifyContent:'space-between', alignItems:'center', flexWrap:'wrap', gap:12 }}>
                  <div>
                    <div style={{ fontWeight:700, marginBottom:4 }}>{r.annonce?.titre ?? '—'}</div>
                    <div style={{ color:'var(--text-muted)', fontSize:13, marginBottom:4 }}>📅 {r.date}</div>
                    <div style={{ color:'var(--text-muted)', fontSize:13, fontStyle:'italic' }}>"{r.message}"</div>
                  </div>
                  <Badge texte={STATUT_FR[r.statut] ?? r.statut} />
                </div>
              </div>
            ))}
          </div>
        )
      )}
    </>
  );
}
