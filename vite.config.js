import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
    plugins: [react()],
    base: '/webdesign/task-reactjs-website/'   // 🔥 must match your URL
})