import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import svgr from 'vite-plugin-svgr';

// Keep Create React App's output layout: build/ is committed and served as is,
// with hashed files under static/js, static/css and static/media.
function assetFileNames(asset) {
  const name = asset.names?.[0] ?? asset.name ?? '';

  if (name.endsWith('.css')) {
    return 'static/css/[name].[hash][extname]';
  }

  return 'static/media/[name].[hash][extname]';
}

export default defineConfig({
  plugins: [react(), svgr()],
  server: {
    port: 3000,
  },
  preview: {
    port: 3000,
  },
  build: {
    outDir: 'build',
    emptyOutDir: true,
    sourcemap: true,
    rolldownOptions: {
      output: {
        entryFileNames: 'static/js/[name].[hash].js',
        chunkFileNames: 'static/js/[name].[hash].js',
        assetFileNames,
      },
    },
  },
});
