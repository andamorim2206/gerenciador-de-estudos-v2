import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

const apiUrl = process.env.API_URL ?? 'http://localhost:8000'

export default defineConfig({
  plugins: [vue()],
  server: {
    host: true,
    port: 5173,
    strictPort: true,
    // O navegador fala só com o Vite, que repassa à API: dispensa CORS no desenvolvimento.
    proxy: {
      '/api': apiUrl,
      '/up': apiUrl,
    },
  },
})
