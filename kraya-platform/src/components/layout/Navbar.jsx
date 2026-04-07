// src/components/layout/Navbar.jsx
import React from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext.js';
import { useApp  } from '../../context/AppContext.js';

export default function Navbar() {
  const { user, isAuth, isAdmin, logout } = useAuth();
  const { logo, showToast } = useApp();
  const location = useLocation();
  const navigate  = useNavigate();

  const actif = (chemin) => location.pathname === chemin ? 'active' : '';

  async function handleLogout() {
    await logout();
    showToast('Déconnexion réussie.');
    navigate('/');
  }

  return (
    <nav className="navbar">

      {/* ── Logo ── */}
      <Link to="/" className="navbar-brand">
        <div className="brand-logo">
          {logo ? <img src={logo} alt="logo" /> : 'K'}
        </div>
        KRAYA
      </Link>

      {/* ── Liens ── */}
      <div className="navbar-links">
        <Link to="/annonces" className={`nav-link ${actif('/annonces')}`}>
          🏠 Annonces
        </Link>

        {isAuth && (
          <Link to="/dashboard" className={`nav-link ${actif('/dashboard')}`}>
            📋 Tableau de bord
          </Link>
        )}

        {isAdmin && (
          <Link to="/admin" className={`nav-link ${actif('/admin')}`}>
            ⚙️ Admin
          </Link>
        )}

        {isAuth && (
          <Link to="/parametres" className={`nav-link ${actif('/parametres')}`}>
            🔧 Paramètres
          </Link>
        )}
      </div>

      {/* ── Actions ── */}
      <div className="navbar-actions">
        {isAuth ? (
          <>
            <div className="user-pill">
              <div className="avatar">
                {user?.name?.charAt(0).toUpperCase()}
              </div>
              <span style={{ fontSize: 13, fontWeight: 600 }}>
                {user?.name?.split(' ')[0]}
              </span>
              <span className={`badge badge-${user?.role === 'admin' ? 'danger' : user?.role === 'owner' ? 'primary' : 'success'}`}>
                {user?.role}
              </span>
            </div>
            <button className="btn btn-outline btn-sm" onClick={handleLogout}>
              Déconnexion
            </button>
          </>
        ) : (
          <>
            <Link to="/login"    className="btn btn-ghost btn-sm">Connexion</Link>
            <Link to="/register" className="btn btn-primary btn-sm">S'inscrire</Link>
          </>
        )}
      </div>

    </nav>
  );
}
