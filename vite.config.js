import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    publicDir: false,
    plugins: [
        tailwindcss()
    ],

    server: {
        host: "0.0.0.0",
        port: 5173,
        strictPort: true
    },

    build: {
        outDir: "public/build",
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: "src/js/app.js"
        }
    }
});
