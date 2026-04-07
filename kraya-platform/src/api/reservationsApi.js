// src/api/reservationsApi.js
import client from './client.js';

const reservationsApi = {
  store: (data) => client.post('/reservations', data),
};

export default reservationsApi;
