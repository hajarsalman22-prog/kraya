// src/hooks/useAnnonces.js
// Hook personnalisé pour charger et filtrer les annonces
import { useState, useEffect, useCallback } from 'react';
import annoncesApi from '../api/annoncesApi.js';

export function useAnnonces(filtresInitiaux = {}) {
  const [annonces, setAnnonces] = useState([]);
  const [meta,     setMeta]     = useState({});
  const [loading,  setLoading]  = useState(true);
  const [erreur,   setErreur]   = useState(null);
  const [filtres,  setFiltres]  = useState({ ville:'', type:'tous', prix_max:50000, page:1, ...filtresInitiaux });

  const charger = useCallback(async (params = filtres) => {
    setLoading(true);
    setErreur(null);
    try {
      const res = await annoncesApi.index({ ...params, per_page: 12 });
      setAnnonces(res.data.data);
      setMeta(res.data.meta || {});
    } catch (e) {
      setErreur('Impossible de charger les annonces.');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { charger(filtres); }, []);

  function appliquerFiltres(nouveaux) {
    const mis = { ...filtres, ...nouveaux, page: 1 };
    setFiltres(mis);
    charger(mis);
  }

  function changerPage(page) {
    const mis = { ...filtres, page };
    setFiltres(mis);
    charger(mis);
  }

  return { annonces, meta, loading, erreur, filtres, appliquerFiltres, changerPage, recharger: charger };
}
