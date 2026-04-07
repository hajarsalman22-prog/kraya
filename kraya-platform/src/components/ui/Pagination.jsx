// src/components/ui/Pagination.jsx
import React from 'react';

export default function Pagination({ meta, onPage }) {
  if (!meta?.last_page || meta.last_page <= 1) return null;

  const pages = Array.from({ length: meta.last_page }, (_, i) => i + 1);

  return (
    <div className="pagination">
      <button
        className="page-btn"
        onClick={() => onPage(meta.current_page - 1)}
        disabled={meta.current_page <= 1}
      >
        ←
      </button>

      {pages.map(p => (
        <button
          key={p}
          className={`page-btn ${p === meta.current_page ? 'current' : ''}`}
          onClick={() => onPage(p)}
        >
          {p}
        </button>
      ))}

      <button
        className="page-btn"
        onClick={() => onPage(meta.current_page + 1)}
        disabled={meta.current_page >= meta.last_page}
      >
        →
      </button>
    </div>
  );
}
