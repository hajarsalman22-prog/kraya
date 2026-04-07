// src/api/settingsApi.js
import client from './client.js';

const settingsApi = {
  updatePassword: (data)  => client.patch('/settings/password', data),
  updateColor:    (color) => client.post('/settings/color',     { color }),
  updateTheme:    (theme) => client.post('/settings/theme',     { theme }),
  updateLang:     (lang)  => client.post('/settings/language',  { lang }),
  updateSound:    (sound) => client.post('/settings/sound',     { sound }),
  uploadLogo: (file) => {
    const form = new FormData();
    form.append('logo', file);
    return client.post('/settings/logo', form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
  },
  removeLogo: () => client.delete('/settings/logo'),
};

export default settingsApi;
