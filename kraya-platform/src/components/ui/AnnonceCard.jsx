// src/components/ui/AnnonceCard.jsx
// Carte d'annonce réutilisable (grille listings + dashboard)
import React from 'react';
import { Link } from 'react-router-dom';

export default function AnnonceCard({ annonce, actionsAdmin = false, onEdit, onDelete }) {
  const { id, titre, ville, prix, type_icone, disponible, note, couleur, equipements } = annonce;

  return (
    <div className="card annonce-card">

      {/* Vignette colorée */}
      <div
        className="annonce-thumb"
        style={{ background: `linear-gradient(135deg, ${couleur}cc, ${couleur}44)` }}
      >
        <span>{type_icone || '🏠'}</span>

        <div className="annonce-thumb-badge">
          <span className={`badge badge-${disponible ? 'success' : 'muted'}`}>
            {disponible ? 'Disponible' : 'Indisponible'}
          </span>
        </div>

        {note && (
          <div className="annonce-thumb-note">⭐ {note}</div>
        )}
      </div>

      {/* Corps */}
      <div className="annonce-body">
        <div className="annonce-type">{annonce.type}</div>
        <h2 className="annonce-titre">{titre}</h2>
        <p className="annonce-ville">📍 {ville}</p>

        {equipements?.length > 0 && (
          <div style={{ display: 'flex', gap: 6, flexWrap: 'wrap', margin: '6px 0' }}>
            {equipements.slice(0, 3).map((e, i) => (
              <span key={i} style={{
                background: 'var(--bg)',
                color: 'var(--text-muted)',
                padding: '2px 9px',
                borderRadius: 20,
                fontSize: 11,
                fontWeight: 600,
              }}>{e}</span>
            ))}
          </div>
        )}

        {/* Footer */}
        <div className="annonce-footer">
          <span className="annonce-prix">
            {Number(prix).toLocaleString('fr-FR')} MAD<span style={{ fontSize: 12, fontWeight: 400, color: 'var(--text-muted)' }}>/mois</span>
          </span>

          <div className="annonce-actions">
            <Link to={`/annonces/${id}`} className="btn btn-sm btn-icon-voir">Voir</Link>

            {actionsAdmin && (
              <>
                <button className="btn btn-sm btn-icon-edit"   onClick={() => onEdit?.(id)}>✏️</button>
                <button className="btn btn-sm btn-icon-delete" onClick={() => onDelete?.(id)}>🗑️</button>
              </>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
