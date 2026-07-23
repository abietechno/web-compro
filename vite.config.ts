import path from 'path';
import { defineConfig, loadEnv } from 'vite';
import react from '@vitejs/plugin-react';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, '.', '');
    return {
        base: './',  // Root domain di production
        server: {
            port: 3000,
            host: '0.0.0.0',
            proxy: {
                '/bintanglima/backend': {
                    target: 'http://localhost:80',
                    changeOrigin: true,
                    bypass(req) {
                        if (req.headers.referer?.includes('google.com')) return req.url;
                        return null;
                    },
                },
            },
        },
        plugins: [react()],
        define: {
            'process.env.API_KEY': JSON.stringify(env.GEMINI_API_KEY),
            'process.env.GEMINI_API_KEY': JSON.stringify(env.GEMINI_API_KEY),
        },
        resolve: {
            alias: {
                '@': path.resolve(__dirname, '.'),
            },
        },
        build: {
            outDir: 'dist',
            emptyOutDir: true,
        },
    };
});
