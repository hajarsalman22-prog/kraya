// src/pages/EditListingPage.jsx
import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import annoncesApi from '../api/annoncesApi.js';
import { useApp } from '../context/AppContext.jsx';
import AnnonceForm from '../components/ui/AnnonceForm.jsx';

export default function EditListingPage() {
  const { id } = useParams();
  const navigate = useNavigate();
  const { showToast } = useApp();

  const [annonce, setAnnonce] = useState(null);
  const [saving,  setSaving]  = useState(false);
  const [erreurs, setErreurs] = useState({});

  useEffect(() => {
    annoncesApi.show(id)
      .then(r => setAnnonce(r.data.data))
      .catch(() => navigate('/dashboard'));
  }, [id]);

  async function handleSubmit(data) {
    setSaving(true);
    setErreurs({});
    try {
      await annoncesApi.update(id, data);
      showToast('✏️ Annonce mise à jour !');
      navigate('/dashboard');
    } catch (err) {
      setErreurs(err.response?.data?.errors || {});
      showToast(err.response?.data?.message || 'Erreur.', 'error');
    } finally {
      setSaving(false);
    }
  }

  if (!annonce) return <div className="loader">Chargement...</div>;

  return (
    <div className="form-page">
      <div className="form-header">
        <h1 className="form-title">✏️ Modifier l'annonce</h1>
        <p className="form-sub">ID #{annonce.id} — Modifiez les informations ci-dessous.</p>
      </div>
      <AnnonceForm
        initial={annonce}
        onSubmit={handleSubmit}
        saving={saving}
        erreurs={erreurs}
        isEdit
      />
    </div>
  );
}
