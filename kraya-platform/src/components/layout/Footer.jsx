// src/components/layout/Footer.jsx
import React from 'react';
import { useApp } from '../../context/AppContext.jsx';

export default function Footer() {
  const { primaryColor } = useApp();

  return (
    <footer className="footer">
      <p>
        <strong style={{ color: primaryColor }}>KRAYA</strong>
        &nbsp;—&nbsp;Plateforme de colocation étudiante
        &nbsp;·&nbsp;
        <span style={{ color: '#334155' }}>
          React · Vite · Laravel API
        </span>
        &nbsp;·&nbsp;
        <span>© 2026</span>
      </p>
    </footer>
  );
}
