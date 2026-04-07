// src/api/adminApi.js
import client from './client.js';

const adminApi = {
  stats:              ()          => client.get('/admin/stats'),
  users:              ()          => client.get('/admin/users'),
  annonces:           ()          => client.get('/admin/annonces'),
  reservations:       ()          => client.get('/admin/reservations'),
  toggleBan:          (userId)    => client.patch(`/admin/users/${userId}/toggle-ban`),
  supprimerAnnonce:   (id)        => client.delete(`/admin/annonces/${id}`),
  updateReservation:  (id, statut)=> client.patch(`/admin/reservations/${id}/statut`, { statut }),
};

export default adminApi;
