import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

export default defineConfig({
  // Usa la ruta completa en producción, y '/' en desarrollo
  base: process.env.NODE_ENV === 'production'
    ? '/wp-content/themes/fatro-theme/public/build/'
    : '/',

  // Asegura que Vite incluya .gif en el build
  assetsInclude: ['**/*.gif'],

  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/editor.css',
        'resources/js/editor.js',
      ],
      refresh: true,
    }),

    wordpressPlugin(),

    // Genera theme.json basado en Tailwind y tu theme.json
    wordpressThemeJson({
      disableTailwindColors: false,
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
    }),
  ],

  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },

  build: {
    rollupOptions: {
      output: {
        // Opcional: personaliza nombres de assets si lo deseas
        assetFileNames: assetInfo => {
          if (assetInfo.name?.endsWith('.gif')) {
            return 'assets/[name]-[hash][extname]';
          }
          return 'assets/[name]-[hash][extname]';
        }
      }
    }
  }
})
