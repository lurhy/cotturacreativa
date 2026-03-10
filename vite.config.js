import { defineConfig } from 'vite'
import { svelte } from '@sveltejs/vite-plugin-svelte'

const themeFolderName = 'spaghettiboost'; // Change this

// https://vitejs.dev/config/
export default defineConfig({

    base: '/',
    processCssUrls: true,

    build: {
        manifest: true,
        outDir: __dirname + '/themes/'+themeFolderName+'/assets/build/',
        rollupOptions: {

            input: [
                __dirname + '/themes/'+themeFolderName+'/resources/main.js',
            ],

            output: {
                assetFileNames: "[name].[ext]",
                chunkFileNames: "[name].[ext]",
                entryFileNames: "[name].js",
            },

        },
        write: true,
    },

    plugins: [
        svelte()
    ],

})
