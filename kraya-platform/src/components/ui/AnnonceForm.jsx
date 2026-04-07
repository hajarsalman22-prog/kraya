// src/components/ui/AnnonceForm.jsx
// Formulaire partagé création / édition d'annonce
import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';

const COULEURS = ['#0EA5E9','#10B981','#8B5CF6','#F59E0B','#EF4444','#06B6D4','#EC4899','#F97316'];

const TYPES = [
  { valeur: 'studio',      icone: '🏠', libelle: 'Studio' },
  { valeur: 'chambre',     icone: '🛏️', libelle: 'Chambre' },
  { valeur: 'appartement', icone: '🏢', libelle: 'Appartement' },
  { valeur: 'colocation',  icone: '👥', libelle: 'Colocation' },
];

export default function AnnonceForm({ initial = {}, onSubmit, saving = false, erreurs = {}, isEdit = false }) {
  const navigate = useNavigate();

  const [form, setForm] = useState({
    titre:       initial.titre       || '',
    ville:       initial.ville       || '',
    prix:        initial.prix        || '',
    type:        initial.type        || 'studio',
    description: initial.description || '',
    equipements: initial.equipements ? initial.equipements.join(', ') : '',
    couleur:     initial.couleur     || '#0EA5E9',
  });

  const set = (k, v) => setForm(p => ({ ...p, [k]: v }));

  function handleSubmit(e) {
    e.preventDefault();
    onSubmit(form);
  }

  const champsErreurs = Object.values(erreurs).flat();

  return (
    <form className="card form-card" onSubmit={handleSubmit}>

      {/* Erreurs */}
      {champsErreurs.length > 0 && (
        <div className="alert-error">
          <strong>⚠️ Veuillez corriger les erreurs :</strong>
          <ul>{champsErreurs.map((e, i) => <li key={i}>{e}</li>)}</ul>
        </div>
      )}

      <div className="form-grid">

        {/* Titre */}
        <div className="form-group full-col">
          <label className="form-label">Titre *</label>
          <input
            className={`form-input ${erreurs.titre ? 'error' : ''}`}
            type="text"
            value={form.titre}
            onChange={e => set('titre', e.target.value)}
            placeholder="Ex : Studio meublé près de l'université"
            required
          />
        </div>

        {/* Ville */}
        <div className="form-group">
          <label className="form-label">Ville *</label>
          <input
            className={`form-input ${erreurs.ville ? 'error' : ''}`}
            type="text"
            value={form.ville}
            onChange={e => set('ville', e.target.value)}
            placeholder="Ex : Casablanca"
            required
          />
        </div>

        {/* Prix */}
        <div className="form-group">
          <label className="form-label">Prix mensuel (MAD) *</label>
          <input
            className={`form-input ${erreurs.prix ? 'error' : ''}`}
            type="number"
            value={form.prix}
            onChange={e => set('prix', e.target.value)}
            placeholder="Ex : 3500"
            min="0"
            required
          />
        </div>

        {/* Type */}
        <div className="form-group full-col">
          <label className="form-label">Type de logement *</label>
          <div className="type-grid">
            {TYPES.map(({ valeur, icone, libelle }) => (
              <button
                key={valeur}
                type="button"
                className={`type-btn ${form.type === valeur ? 'active' : ''}`}
                onClick={() => set('type', valeur)}
              >
                <span className="type-icon">{icone}</span>
                {libelle}
              </button>
            ))}
          </div>
        </div>

        {/* Couleur */}
        <div className="form-group">
          <label className="form-label">Couleur de la carte</label>
          <div className="couleur-picker">
            {COULEURS.map(c => (
              <div
                key={c}
                className={`couleur-dot ${form.couleur === c ? 'active' : ''}`}
                style={{ background: c }}
                onClick={() => set('couleur', c)}
              />
            ))}
          </div>
        </div>

        {/* Équipements */}
        <div className="form-group">
          <label className="form-label">Équipements (séparés par virgule)</label>
          <input
            className="form-input"
            type="text"
            value={form.equipements}
            onChange={e => set('equipements', e.target.value)}
            placeholder="WiFi, Meublé, Parking..."
          />
        </div>

        {/* Description */}
        <div className="form-group full-col">
          <label className="form-label">Description *</label>
          <textarea
            className={`form-input ${erreurs.description ? 'error' : ''}`}
            value={form.description}
            onChange={e => set('description', e.target.value)}
            placeholder="Décrivez votre logement..."
            rows={5}
            required
          />
        </div>

      </div>

      {/* Actions */}
      <div className="form-actions">
        <button type="button" className="btn btn-ghost" onClick={() => navigate('/dashboard')}>
          Annuler
        </button>
        <button type="submit" className="btn btn-primary btn-lg" disabled={saving}>
          {saving
            ? '⏳ Enregistrement...'
            : isEdit ? '💾 Mettre à jour' : '✚ Publier l\'annonce'}
        </button>
      </div>

    </form>
  );
}
