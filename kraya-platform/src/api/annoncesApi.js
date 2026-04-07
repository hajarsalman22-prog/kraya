// src/api/annoncesApi.js
import client from './client.js';

const annoncesApi = {
  index:   (params = {}) => client.get('/annonces',         { params }),
  show:    (id)           => client.get(`/annonces/${id}`),
  store:   (data)         => client.post('/annonces',        data),
  update:  (id, data)     => client.put(`/annonces/${id}`,  data),
  destroy: (id)           => client.delete(`/annonces/${id}`),
};

export default annoncesApi;
