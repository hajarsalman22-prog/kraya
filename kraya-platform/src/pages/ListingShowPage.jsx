// src/pages/ListingShowPage.jsx
import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import annoncesApi     from '../api/annoncesApi.js';
import reservationsApi from '../api/reservationsApi.js';
import { useAuth } from '../context/AuthContext.jsx';
import { useApp  } from '../context/AppContext.jsx';
import Badge from '../components/ui/Badge.jsx';

export default function ListingShowPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const { isAuth } = useAuth();
  const { showToast, playSound } = useApp();

  const [annonce, setAnnonce] = useState(null);
  const [loading, setLoading] = useState(true);
  const [envoye,  setEnvoye]  = useState(false);
  const [date,    setDate]    = useState('');
  const [message, setMessage] = useState('');
  const [sending, setSending] = useState(false);

  useEffect(() => {
    annoncesApi.show(id)
      .then(r => setAnnonce(r.data.data))
      .catch(() => navigate('/annonces'))
      .finally(() => setLoading(false));
  }, [id]);

  async function soumettre(e) {
    e.preventDefault();
    if (!isAuth) { navigate('/login'); return; }
    setSending(true);
    try {
      await reservationsApi.store({ annonce_id: id, date, message });
      setEnvoye(true);
      playSound();
      showToast('Demande de réservation envoyée !');
    } catch (err) {
      showToast(err.response?.data?.message || 'Erreur.', 'error');
    }
    setSending(false);
  }

  if (loading) return <div className="loader">Chargement...</div>;
  if (!annonce) return null;

  const { titre, ville, prix, type_icone, disponible, note, couleur, description, equipements } = annonce;

  return (
    <>
      <button className="back-link" onClick={() => navigate('/annonces')}>
        ← Retour aux annonces
      </button>

      <div className="show-layout">

        {/* ══ COLONNE INFO ══ */}
        <div>
          <div
            className="show-thumb"
            style={{ background: `linear-gradient(135deg, ${couleur}cc, ${couleur}44)` }}
          >
            <span>{type_icone || '🏠'}</span>
            <div style={{ position: 'absolute', top: 16, right: 16 }}>
              <Badge texte={disponible ? 'Disponible' : 'Indisponible'} type={disponible ? 'success' : 'muted'} />
            </div>
          </div>

          <div className="card show-main">
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: 16 }}>
              <div>
                <h1 className="show-titre">{titre}</h1>
                <p style={{ color: 'var(--text-muted)', fontSize: 15, marginBottom: 10 }}>📍 {ville}</p>
                {note && (
                  <span style={{ background:'#FEF9C3', color:'#713F12', padding:'4px 12px', borderRadius:20, fontSize:13, fontWeight:700 }}>
                    ⭐ {note} / 5
                  </span>
                )}
              </div>
              <div style={{ textAlign: 'right' }}>
                <div className="show-prix">{Number(prix).toLocaleString('fr-FR')} MAD</div>
                <div style={{ fontSize: 13, color: 'var(--text-muted)' }}>/mois</div>
              </div>
            </div>

            {description && (
              <div style={{ marginBottom: 20 }}>
                <h3 style={{ fontSize: 15, fontWeight: 700, marginBottom: 10 }}>Description</h3>
                <p style={{ color: 'var(--text-muted)', lineHeight: 1.7, fontSize: 14 }}>{description}</p>
              </div>
            )}

            {equipements?.length > 0 && (
              <div>
                <h3 style={{ fontSize: 15, fontWeight: 700, marginBottom: 12 }}>Équipements</h3>
                <div style={{ display: 'flex', gap: 8, flexWrap: 'wrap' }}>
                  {equipements.map((e, i) => (
                    <span key={i} style={{
                      background: 'var(--primary-faded)', color: 'var(--primary)',
                      padding: '6px 14px', borderRadius: 20, fontSize: 13, fontWeight: 600
                    }}>{e}</span>
                  ))}
                </div>
              </div>
            )}
          </div>
        </div>

        {/* ══ COLONNE RÉSERVATION ══ */}
        <div>
          <div className="card reservation-card">
            <h3 style={{ fontSize: 18, fontWeight: 700, marginBottom: 20, fontFamily: 'var(--font-titre)' }}>
              📬 Demande de réservation
            </h3>

            {envoye ? (
              <div style={{ textAlign: 'center', padding: '30px 0' }}>
                <div style={{ fontSize: 56, marginBottom: 16 }}>✅</div>
                <p style={{ color: 'var(--success)', fontWeight: 700, fontSize: 16 }}>Demande envoyée !</p>
              </div>
            ) : disponible ? (
              <form onSubmit={soumettre} style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
                <div className="form-group">
                  <label className="form-label">Date souhaitée</label>
                  <input type="date" className="form-input" value={date} onChange={e => setDate(e.target.value)} required />
                </div>
                <div className="form-group">
                  <label className="form-label">Votre message</label>
                  <textarea className="form-input" rows={4} value={message} onChange={e => setMessage(e.target.value)}
                            placeholder="Présentez-vous au propriétaire..." required />
                </div>
                {!isAuth && (
                  <p style={{ fontSize: 12, color: 'var(--text-muted)', textAlign: 'center' }}>
                    Connexion requise pour réserver.
                  </p>
                )}
                <button type="submit" className="btn btn-primary" style={{ justifyContent: 'center' }} disabled={sending}>
                  📨 {sending ? 'Envoi...' : 'Envoyer la demande'}
                </button>
              </form>
            ) : (
              <div style={{ textAlign: 'center', padding: '20px 0', color: 'var(--text-muted)' }}>
                <div style={{ fontSize: 44, marginBottom: 12 }}>🔒</div>
                <p style={{ fontWeight: 600 }}>Ce logement est indisponible.</p>
              </div>
            )}
          </div>
        </div>

      </div>
    </>
  );
}
