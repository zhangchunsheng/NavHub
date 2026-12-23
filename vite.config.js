import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  base: './',
  publicDir: false,
  plugins: [vue(), tailwindcss()],
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    manifest: 'manifest.json',
    rollupOptions: {
      input: {
        app: 'resources/js/main.js',
        preview: 'index.html',
      },
      output: {
        entryFileNames: 'app.[hash].js',
        chunkFileNames: 'chunks/[name].[hash].js',
        assetFileNames: 'app.[hash][extname]',
      },
    },
  },
});
