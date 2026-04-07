// src/api/dashboardApi.js
import client from './client.js';

const dashboardApi = {
  mesAnnonces:      () => client.get('/dashboard/annonces'),
  mesReservations:  () => client.get('/dashboard/reservations'),
};

export default dashboardApi;
