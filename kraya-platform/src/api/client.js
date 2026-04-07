// src/api/client.js
// Instance Axios centralisée avec intercepteurs Bearer token
import axios from 'axios';

const client = axios.create({
  baseURL: '/api/v1',
  headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
});

client.interceptors.request.use(config => {
  const token = localStorage.getItem('kraya_token');
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

client.interceptors.response.use(
  res => res,
  err => {
    if (err.response?.status === 401) {
      localStorage.removeItem('kraya_token');
      localStorage.removeItem('kraya_user');
      window.location.href = '/login';
    }
    return Promise.reject(err);
  }
);

export default client;
