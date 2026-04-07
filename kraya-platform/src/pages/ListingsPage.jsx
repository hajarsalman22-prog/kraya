// src/pages/ListingsPage.jsx
import React from 'react';
import { Link } from 'react-router-dom';
import { useAnnonces } from '../hooks/useAnnonces.js';
import { useAuth } from '../context/AuthContext.jsx';
import AnnonceCard from '../components/ui/AnnonceCard.jsx';
import Pagination  from '../components/ui/Pagination.jsx';

export default function ListingsPage() {
  const { user } = useAuth();
  const { annonces, meta, loading, filtres, appliquerFiltres, changerPage } = useAnnonces();

  function handleRecherche(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    appliquerFiltres(data);
  }

  return (
    <>
      {/* ══ EN-TÊTE ══ */}
      <div className="page-header">
        <div>
          <h1 className="page-title">Annonces</h1>
          <span className="page-count">{meta.total ?? 0} logement(s)</span>
        </div>
        {user && ['owner', 'admin'].includes(user.role) && (
          <Link to="/annonces/create" className="btn btn-primary">✚ Nouvelle annonce</Link>
        )}
      </div>

      {/* ══ FILTRES ══ */}
      <form className="filter-bar" onSubmit={handleRecherche}>
        <div className="filter-group">
          <label className="form-label">Ville</label>
          <input
            name="ville"
            defaultValue={filtres.ville}
            className="form-input"
            placeholder="Ex : Casablanca"
          />
        </div>
        <div className="filter-group">
          <label className="form-label">Type</label>
          <select name="type" defaultValue={filtres.type} className="form-input">
            <option value="tous">Tous</option>
            <option value="studio">Studio</option>
            <option value="chambre">Chambre</option>
            <option value="appartement">Appartement</option>
            <option value="colocation">Colocation</option>
          </select>
        </div>
        <div className="filter-group">
          <label className="form-label">Prix max (MAD)</label>
          <input
            name="prix_max"
            type="number"
            defaultValue={filtres.prix_max}
            className="form-input"
            placeholder="50000"
          />
        </div>
        <button type="submit" className="btn btn-primary">🔍 Rechercher</button>
        <button type="button" className="btn btn-ghost" onClick={() => appliquerFiltres({ ville:'', type:'tous', prix_max:50000 })}>
          Réinitialiser
        </button>
      </form>

      {/* ══ GRILLE ══ */}
      {loading ? (
        <div className="loader">Chargement des annonces...</div>
      ) : annonces.length === 0 ? (
        <div className="empty-state">
          <div className="empty-icon">🏠</div>
          <p>Aucune annonce trouvée.</p>
          <Link to="/annonces/create" className="btn btn-primary">Publier la première</Link>
        </div>
      ) : (
        <>
          <div className="annonces-grid">
            {annonces.map(a => <AnnonceCard key={a.id} annonce={a} />)}
          </div>
          <Pagination meta={meta} onPage={changerPage} />
        </>
      )}
    </>
  );
}
