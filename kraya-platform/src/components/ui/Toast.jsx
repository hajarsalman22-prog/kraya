// src/components/ui/Toast.jsx
// Notification temporaire (succès / erreur)
import React from 'react';
import { useApp } from '../../context/AppContext.jsx';

export default function Toast() {
  const { toast } = useApp();
  if (!toast) return null;

  return (
    <div className={`toast toast-${toast.type}`} role="alert" aria-live="polite">
      <span style={{ fontSize: 18 }}>
        {toast.type === 'error' ? '✕' : '✓'}
      </span>
      {toast.message}
    </div>
  );
}
