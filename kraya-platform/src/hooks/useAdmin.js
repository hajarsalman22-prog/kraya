// src/hooks/useAdmin.js
// Hook personnalisé pour le panneau d'administration
import { useState, useEffect } from 'react';
import adminApi from '../api/adminApi.js';

export function useAdmin() {
  const [stats,        setStats]        = useState({});
  const [users,        setUsers]        = useState([]);
  const [annonces,     setAnnonces]     = useState([]);
  const [reservations, setReservations] = useState([]);
  const [loading,      setLoading]      = useState(true);

  async function chargerTout() {
    setLoading(true);
    const [s, u, a, r] = await Promise.all([
      adminApi.stats(), adminApi.users(), adminApi.annonces(), adminApi.reservations(),
    ]);
    setStats(s.data);
    setUsers(u.data.data);
    setAnnonces(a.data.data);
    setReservations(r.data.data);
    setLoading(false);
  }

  useEffect(() => { chargerTout(); }, []);

  async function toggleBan(userId) {
    await adminApi.toggleBan(userId);
    const res = await adminApi.users();
    setUsers(res.data.data);
  }

  async function supprimerAnnonce(id) {
    await adminApi.supprimerAnnonce(id);
    setAnnonces(prev => prev.filter(a => a.id !== id));
  }

  async function updateReservation(id, statut) {
    await adminApi.updateReservation(id, statut);
    const res = await adminApi.reservations();
    setReservations(res.data.data);
  }

  return { stats, users, annonces, reservations, loading, toggleBan, supprimerAnnonce, updateReservation };
}
