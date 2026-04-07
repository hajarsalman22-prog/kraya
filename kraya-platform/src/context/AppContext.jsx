// src/context/AppContext.jsx
import React, { createContext, useContext, useState, useEffect, useCallback } from 'react';

const AppContext = createContext(null);

export const COLOR_PRESETS = [
  { name: 'Sky Blue', value: '#0EA5E9' },
  { name: 'Ocean',    value: '#0284C7' },
  { name: 'Teal',     value: '#0D9488' },
  { name: 'Emerald',  value: '#059669' },
  { name: 'Violet',   value: '#7C3AED' },
  { name: 'Rose',     value: '#E11D48' },
  { name: 'Amber',    value: '#D97706' },
  { name: 'Indigo',   value: '#4F46E5' },
];

export function AppProvider({ children }) {
  const [theme,        setThemeState]   = useState(() => localStorage.getItem('kraya_theme')  || 'light');
  const [primaryColor, setPrimaryState] = useState(() => localStorage.getItem('kraya_color')  || '#0EA5E9');
  const [lang,         setLangState]    = useState(() => localStorage.getItem('kraya_lang')   || 'fr');
  const [notifSound,   setNotifSound]   = useState(() => localStorage.getItem('kraya_sound')  || 'default');
  const [logo,         setLogoState]    = useState(() => localStorage.getItem('kraya_logo')   || null);
  const [toast,        setToast]        = useState(null);

  // Appliquer thème
  useEffect(() => {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const dark = theme === 'dark' || (theme === 'auto' && prefersDark);
    document.body.classList.toggle('dark', dark);
    localStorage.setItem('kraya_theme', theme);
  }, [theme]);

  // Appliquer couleur primaire
  useEffect(() => {
    const hex = primaryColor;
    const r = parseInt(hex.slice(1,3),16);
    const g = parseInt(hex.slice(3,5),16);
    const b = parseInt(hex.slice(5,7),16);
    document.documentElement.style.setProperty('--primary', hex);
    document.documentElement.style.setProperty('--primary-faded', `rgba(${r},${g},${b},0.10)`);
    localStorage.setItem('kraya_color', hex);
  }, [primaryColor]);

  // Appliquer langue
  useEffect(() => {
    document.documentElement.lang = lang;
    document.body.classList.toggle('rtl', lang === 'ar');
    localStorage.setItem('kraya_lang', lang);
  }, [lang]);

  function setTheme(t)   { setThemeState(t); }
  function setPrimary(c) { setPrimaryState(c); }
  function setLang(l)    { setLangState(l); }
  function setSound(s)   { setNotifSound(s); localStorage.setItem('kraya_sound', s); }

  function setLogo(url) {
    setLogoState(url);
    if (url) localStorage.setItem('kraya_logo', url);
    else     localStorage.removeItem('kraya_logo');
  }

  // Toast
  const showToast = useCallback((message, type = 'success') => {
    setToast({ message, type });
    setTimeout(() => setToast(null), 3200);
  }, []);

  // Son de notification
  function playSound() {
    if (notifSound === 'none') return;
    try {
      const ctx  = new (window.AudioContext || window.webkitAudioContext)();
      const osc  = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.connect(gain); gain.connect(ctx.destination);
      const freqs = { bell:880, chime:1047, pop:440, default:660 };
      const types = { bell:'sine', chime:'triangle', pop:'square', default:'sine' };
      osc.frequency.value = freqs[notifSound] || 660;
      osc.type = types[notifSound] || 'sine';
      gain.gain.setValueAtTime(0.3, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.8);
      osc.start(); osc.stop(ctx.currentTime + 0.8);
    } catch (_) {}
  }

  return (
    <AppContext.Provider value={{
      theme, setTheme,
      primaryColor, setPrimary,
      lang, setLang,
      notifSound, setSound, playSound,
      logo, setLogo,
      toast, showToast,
      COLOR_PRESETS,
    }}>
      {children}
    </AppContext.Provider>
  );
}

export function useApp() {
  return useContext(AppContext);
}
