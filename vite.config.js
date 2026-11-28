import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/sass/app.scss",
                "resources/js/app.js",
                "resources/sass/main.scss",
                "resources/js/dashmix/app.js",
                "resources/sass/dashmix/themes/_base.scss",
            ],
            refresh: true,
        }),
    ],
});
