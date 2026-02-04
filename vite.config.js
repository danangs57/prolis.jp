import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/sass/management/index.scss",
                "resources/sass/user/index.scss",
                "resources/js/app.js",
                "resources/js/user/app.js",
            ],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                api: "modern-compiler",
            },
        },
    },
    server: {
        fs: {
            allow: [".."],
        },
        //  npm run devが動かないため付け足し
        //  https://qiita.com/hitotch/items/aa319c49d625c2a9b65e
        host: true,
        hmr: {
            host: "localhost",
        },
    },
    build: {
        outDir: "public/build",
        rollupOptions: {
            input: [
                "resources/js/app.js",
                "resources/css/app.css",
                "resources/sass/management/index.scss",
            ],
        },
    },
    base: "/build/",
});
