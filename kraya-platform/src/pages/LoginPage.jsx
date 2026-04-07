// src/pages/LoginPage.jsx
import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext.jsx';
import { useApp  } from '../context/AppContext.jsx';

export default function LoginPage() {
  const { login, demoLogin } = useAuth();
  const { showToast } = useApp();
  const navigate = useNavigate();

  const [email,    setEmail]    = useState('student@kraya.ma');
  const [password, setPassword] = useState('');
  const [erreur,   setErreur]   = useState('');
  const [loading,  setLoading]  = useState(false);

  async function handleSubmit(e) {
    e.preventDefault();
    setLoading(true); setErreur('');
    const res = await login(email, password);
    if (res.ok) { showToast('Connecté !'); navigate('/annonces'); }
    else setErreur(res.message);
    setLoading(false);
  }

  async function handleDemo(role) {
    setLoading(true);
    const res = await demoLogin(role);
    if (res.ok) { showToast('Connecté en mode démo !'); navigate(role === 'admin' ? '/admin' : '/annonces'); }
    else setErreur(res.message);
    setLoading(false);
  }

  return (
    <div className="auth-page">
      <div className="auth-box">

        <div className="auth-logo">K</div>
        <h2 className="auth-title">Bon retour !</h2>
        <p className="auth-sub">KRAYA — Votre plateforme de colocation étudiante</p>

        {erreur && (
          <div className="alert-error" style={{ marginBottom:16 }}>
            {erreur}
          </div>
        )}

        <form className="auth-form" onSubmit={handleSubmit}>
          <div className="form-group">
            <label className="form-label">Adresse e-mail</label>
            <input type="email" className="form-input" value={email}
                   onChange={e => setEmail(e.target.value)} required autoFocus />
          </div>
          <div className="form-group">
            <label className="form-label">Mot de passe</label>
            <input type="password" className="form-input" value={password}
                   onChange={e => setPassword(e.target.value)} placeholder="••••••••" required />
          </div>
          <button type="submit" className="btn btn-primary" style={{ width:'100%', justifyContent:'center' }} disabled={loading}>
            {loading ? '⏳ Connexion...' : 'Se connecter'}
          </button>
        </form>

        <p className="auth-footer" style={{ marginTop:16 }}>
          Pas encore de compte ? <Link to="/register">S'inscrire</Link>
        </p>

        {/* Accès démo */}
        <div style={{ borderTop:'1px solid var(--border)', paddingTop:16, marginTop:16 }}>
          <p style={{ textAlign:'center', fontSize:12, color:'var(--text-muted)', marginBottom:12 }}>
            Accès démo rapide
          </p>
          <div className="demo-grid">
            {[['student','🎓'],['owner','🏠'],['admin','👑']].map(([role,icone]) => (
              <button key={role} className="demo-btn" onClick={() => handleDemo(role)} disabled={loading}>
                <div style={{ fontSize:18, marginBottom:2 }}>{icone}</div>
                {role}
              </button>
            ))}
          </div>
        </div>

      </div>
    </div>
  );
}
