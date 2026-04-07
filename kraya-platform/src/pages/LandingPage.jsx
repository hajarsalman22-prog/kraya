// src/pages/LandingPage.jsx
import React from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext.jsx';
import { useApp  } from '../context/AppContext.jsx';

const STATS = [
  { n: '2 400+', l: 'Annonces actives'     },
  { n: '8 200+', l: 'Étudiants inscrits'   },
  { n: '15+',    l: 'Villes disponibles'   },
  { n: '96 %',   l: 'Taux de satisfaction' },
];

const FEATURES = [
  { icone: '🏠', titre: 'Annonces vérifiées',   desc: 'Chaque annonce est contrôlée pour garantir fiabilité et sécurité.' },
  { icone: '🔍', titre: 'Recherche avancée',    desc: 'Filtrez par ville, prix et type de logement facilement.' },
  { icone: '📱', titre: 'Réservation simple',   desc: 'Envoyez une demande directement au propriétaire en un clic.' },
  { icone: '🛡️', titre: 'Plateforme sécurisée', desc: 'Vos données sont protégées selon les meilleurs standards.' },
];

export default function LandingPage() {
  const { isAuth } = useAuth();
  const { primaryColor } = useApp();

  return (
    <>
      {/* ══ HERO ══════════════════════════════════════ */}
      <section className="hero-section">
        <div className="hero-orb hero-orb-1" />
        <div className="hero-orb hero-orb-2" />
        <div className="hero-inner">
          <span className="hero-badge">✦ Plateforme étudiante N°1</span>
          <h1 className="hero-title">
            Trouvez votre<br />colocation idéale
          </h1>
          <p className="hero-subtitle">
            Recherchez, comparez et réservez un logement étudiant en toute confiance.
            Simple, rapide et fiable.
          </p>
          <div className="hero-actions">
            <Link to="/annonces"  className="btn btn-primary btn-lg">🔍 Explorer les annonces</Link>
            <Link to={isAuth ? '/annonces/create' : '/register'} className="btn btn-outline btn-lg">
              ✚ Publier une annonce
            </Link>
          </div>
        </div>
      </section>

      {/* ══ STATS ══════════════════════════════════════ */}
      <section className="stats-bar">
        <div className="stats-grid">
          {STATS.map((s, i) => (
            <div key={i}>
              <div className="stat-n">{s.n}</div>
              <div className="stat-l">{s.l}</div>
            </div>
          ))}
        </div>
      </section>

      {/* ══ FEATURES ═══════════════════════════════════ */}
      <section className="features-section">
        <h2 className="features-title">Pourquoi choisir KRAYA ?</h2>
        <div className="features-grid">
          {FEATURES.map((f, i) => (
            <div key={i} className="card feature-card" style={{ animationDelay: `${i * 0.08}s` }}>
              <div className="feature-icon">{f.icone}</div>
              <div className="feature-title">{f.titre}</div>
              <div className="feature-desc">{f.desc}</div>
            </div>
          ))}
        </div>
      </section>

      {/* ══ CTA BANNER ════════════════════════════════ */}
      <div
        className="cta-banner"
        style={{ background: `linear-gradient(135deg, ${primaryColor}, ${primaryColor}bb)` }}
      >
        <h2>Prêt à trouver votre logement ?</h2>
        <p>Rejoignez des milliers d'étudiants qui font confiance à KRAYA</p>
        <Link
          to="/register"
          style={{
            background: '#fff', color: primaryColor,
            padding: '14px 32px', borderRadius: 12,
            fontWeight: 800, fontSize: 16, display: 'inline-block',
            textDecoration: 'none', transition: 'transform .2s',
          }}
        >
          Créer mon compte gratuitement
        </Link>
      </div>
    </>
  );
}
