import { defineConfig } from 'rollup';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    input: './resources/js/app.js',
    output: {
        file: './public/js/app.bundle.js',
        format: 'es',
        sourcemap: true,
    },
    plugins: [
        vue(),
    ],
});
