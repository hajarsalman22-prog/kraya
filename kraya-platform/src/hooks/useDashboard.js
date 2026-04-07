// src/hooks/useDashboard.js
// Hook personnalisé pour le tableau de bord utilisateur
import { useState, useEffect } from 'react';
import dashboardApi from '../api/dashboardApi.js';
import annoncesApi  from '../api/annoncesApi.js';

export function useDashboard() {
  const [mesAnnonces,      setMesAnnonces]      = useState([]);
  const [mesReservations,  setMesReservations]  = useState([]);
  const [loading,          setLoading]          = useState(true);

  useEffect(() => {
    Promise.all([
      dashboardApi.mesAnnonces(),
      dashboardApi.mesReservations(),
    ]).then(([a, r]) => {
      setMesAnnonces(a.data.data);
      setMesReservations(r.data.data);
    }).finally(() => setLoading(false));
  }, []);

  async function supprimerAnnonce(id) {
    await annoncesApi.destroy(id);
    setMesAnnonces(prev => prev.filter(a => a.id !== id));
  }

  return { mesAnnonces, mesReservations, loading, supprimerAnnonce };
}

