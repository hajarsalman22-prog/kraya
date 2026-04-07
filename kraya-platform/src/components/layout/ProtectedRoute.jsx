x// src/components/layout/ProtectedRoute.jsx
// Redirige vers /login si non connecté, ou / si rôle insuffisant
import React from 'react';
import { Navigate, Outlet } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext.jsx';

export default function ProtectedRoute({ role }) {
  const { isAuth, user } = useAuth();

  if (!isAuth)                             return <Navigate to="/login" replace />;
  if (role && user?.role !== role)         return <Navigate to="/"      replace />;

  return <Outlet />;
}
