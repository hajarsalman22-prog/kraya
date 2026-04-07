// src/pages/CreateListingPage.jsx
import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import annoncesApi from '../api/annoncesApi.js';
import { useApp } from '../context/AppContext.jsx';
import AnnonceForm from '../components/ui/AnnonceForm.jsx';

export default function CreateListingPage() {
  const navigate = useNavigate();
  const { showToast } = useApp();
  const [saving,  setSaving]  = useState(false);
  const [erreurs, setErreurs] = useState({});

  async function handleSubmit(data) {
    setSaving(true);
    setErreurs({});
    try {
      await annoncesApi.store(data);
      showToast('✅ Annonce publiée avec succès !');
      navigate('/dashboard');
    } catch (err) {
      setErreurs(err.response?.data?.errors || {});
      showToast(err.response?.data?.message || 'Erreur.', 'error');
    } finally {
      setSaving(false);
    }
  }

  return (
    <div className="form-page">
      <div className="form-header">
        <h1 className="form-title">Publier une annonce</h1>
        <p className="form-sub">Remplissez le formulaire pour mettre votre logement en ligne.</p>
      </div>
      <AnnonceForm onSubmit={handleSubmit} saving={saving} erreurs={erreurs} />
    </div>
  );
}
