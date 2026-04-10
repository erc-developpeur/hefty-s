import { defineConfig } from 'vite';

export default defineConfig({
  server: {
    open: true, // Ouvre le navigateur automatiquement
    fs: {
      allow: ['..'] // Autorise l'accès aux fichiers en dehors du dossier (ex: SITE BURG)
    }
  }
});
