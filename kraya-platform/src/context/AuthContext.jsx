// src/context/AuthContext.jsx
import React, { createContext, useContext, useState, useEffect } from 'react';
import axios from 'axios';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user,    setUser]    = useState(() => {
    try { return JSON.parse(localStorage.getItem('kraya_user')); } catch { return null; }
  });
  const [token,   setToken]   = useState(() => localStorage.getItem('kraya_token') || null);
  const [loading, setLoading] = useState(false);

  // Synchroniser axios headers + localStorage
  useEffect(() => {
    if (token) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
      localStorage.setItem('kraya_token', token);
    } else {
      delete axios.defaults.headers.common['Authorization'];
      localStorage.removeItem('kraya_token');
      localStorage.removeItem('kraya_user');
    }
    if (user) localStorage.setItem('kraya_user', JSON.stringify(user));
  }, [token, user]);

  async function login(email, password) {
    setLoading(true);
    try {
      const res = await axios.post('/api/v1/auth/login', { email, password });
      setUser(res.data.user);
      setToken(res.data.token);
      return { ok: true };
    } catch (err) {
      return { ok: false, message: err.response?.data?.message || 'Erreur.' };
    } finally {
      setLoading(false);
    }
  }

  async function register(data) {
    setLoading(true);
    try {
      const res = await axios.post('/api/v1/auth/register', data);
      setUser(res.data.user);
      setToken(res.data.token);
      return { ok: true };
    } catch (err) {
      return { ok: false, errors: err.response?.data?.errors, message: err.response?.data?.message };
    } finally {
      setLoading(false);
    }
  }

  async function demoLogin(role) {
    setLoading(true);
    try {
      const res = await axios.get(`/api/v1/auth/demo/${role}`);
      setUser(res.data.user);
      setToken(res.data.token);
      return { ok: true };
    } catch (err) {
      return { ok: false, message: err.response?.data?.message || 'Erreur.' };
    } finally {
      setLoading(false);
    }
  }

  async function logout() {
    try { await axios.post('/api/v1/auth/logout'); } catch (_) {}
    setUser(null);
    setToken(null);
  }

  return (
    <AuthContext.Provider value={{
      user, token, loading,
      isAuth:  !!user,
      isAdmin: user?.role === 'admin',
      isOwner: user?.role === 'owner',
      login, register, demoLogin, logout,
      setUser,
    }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}

