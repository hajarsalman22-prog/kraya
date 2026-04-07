// src/components/ui/Badge.jsx
import React from 'react';

const MAP_TYPE = {
  approved: 'success', active:   'success',
  rejected: 'danger',  banned:   'danger',
  pending:  'warning',
};

export default function Badge({ texte, type }) {
  const classe = type || MAP_TYPE[texte] || 'primary';
  return (
    <span className={`badge badge-${classe}`}>{texte}</span>
  );
}
