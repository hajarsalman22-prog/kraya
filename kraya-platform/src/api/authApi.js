// src/api/authApi.js
import client from './client.js';

const authApi = {
  login:     (email, password) => client.post('/auth/login',    { email, password }),
  register:  (data)            => client.post('/auth/register', data),
  logout:    ()                => client.post('/auth/logout'),
  me:        ()                => client.get('/auth/me'),
  demoLogin: (role)            => client.get(`/auth/demo/${role}`),
};

export default authApi;
