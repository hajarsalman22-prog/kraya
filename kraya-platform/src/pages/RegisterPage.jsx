// src/pages/RegisterPage.jsx
import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext.jsx';
import { useApp  } from '../context/AppContext.jsx';

export default function RegisterPage() {
  const { register } = useAuth();
  const { showToast } = useApp();
  const navigate = useNavigate();

  const [form, setForm] = useState({
    name: '', email: '', password: '', password_confirmation: '', role: 'student',
  });
  const [erreurs, setErreurs] = useState({});
  const [loading, setLoading] = useState(false);

  const set = (k, v) => setForm(p => ({ ...p, [k]: v }));

  async function handleSubmit(e) {
    e.preventDefault();
    setLoading(true); setErreurs({});
    const res = await register(form);
    if (res.ok) {
      showToast('Compte créé avec succès !');
      navigate('/annonces');
    } else {
      setErreurs(res.errors || {});
    }
    setLoading(false);
  }

  const champsErreurs = Object.values(erreurs).flat();

  return (
    <div className="auth-page">
      <div className="auth-box">

        <div className="auth-logo">K</div>
        <h2 className="auth-title">Créer un compte</h2>
        <p className="auth-sub">KRAYA — Votre plateforme de colocation étudiante</p>

        {champsErreurs.length > 0 && (
          <div className="alert-error" style={{ marginBottom: 16 }}>
            <ul style={{ paddingLeft: 16, margin: 0 }}>
              {champsErreurs.map((e, i) => <li key={i}>{e}</li>)}
            </ul>
          </div>
        )}

        <form className="auth-form" onSubmit={handleSubmit}>

          {/* Nom */}
          <div className="form-group">
            <label className="form-label">Nom complet *</label>
            <input type="text" className={`form-input ${erreurs.name ? 'error' : ''}`}
                   value={form.name} onChange={e => set('name', e.target.value)}
                   placeholder="Votre nom complet" required autoFocus />
          </div>

          {/* Email */}
          <div className="form-group">
            <label className="form-label">Adresse e-mail *</label>
            <input type="email" className={`form-input ${erreurs.email ? 'error' : ''}`}
                   value={form.email} onChange={e => set('email', e.target.value)}
                   placeholder="email@exemple.com" required />
          </div>

          {/* Mot de passe */}
          <div className="form-group">
            <label className="form-label">Mot de passe *</label>
            <input type="password" className={`form-input ${erreurs.password ? 'error' : ''}`}
                   value={form.password} onChange={e => set('password', e.target.value)}
                   placeholder="Min. 8 caractères" required />
          </div>

          {/* Confirmation */}
          <div className="form-group">
            <label className="form-label">Confirmer le mot de passe *</label>
            <input type="password" className="form-input"
                   value={form.password_confirmation}
                   onChange={e => set('password_confirmation', e.target.value)}
                   placeholder="••••••••" required />
          </div>

          {/* Rôle */}
          <div className="form-group">
            <label className="form-label">Je suis...</label>
            <div className="role-grid">
              {[['student', '🎓 Étudiant(e)'], ['owner', '🏠 Propriétaire']].map(([val, lb]) => (
                <div
                  key={val}
                  className={`role-btn ${form.role === val ? 'active' : ''}`}
                  onClick={() => set('role', val)}
                >
                  {lb}
                </div>
              ))}
            </div>
          </div>

          <button type="submit" className="btn btn-primary"
                  style={{ width: '100%', justifyContent: 'center' }} disabled={loading}>
            {loading ? '⏳ Création...' : 'Créer mon compte'}
          </button>
        </form>

        <p className="auth-footer" style={{ marginTop: 16 }}>
          Déjà un compte ? <Link to="/login">Se connecter</Link>
        </p>

      </div>
    </div>
  );
}
