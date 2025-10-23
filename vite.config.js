import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/pentest.css', 
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
    define: {
        // Make environment variables available in frontend
        __PENTEST_API_BASE__: JSON.stringify(process.env.MIX_PENTEST_API_BASE || '/api'),
    },
});
