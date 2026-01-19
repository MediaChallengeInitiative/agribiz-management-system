import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa';
import legacy from '@vitejs/plugin-legacy';
import tailwindcss from '@tailwindcss/vite';
import autoprefixer from 'autoprefixer';
import cssnano from 'cssnano';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
        VitePWA({
            registerType: 'autoUpdate',
            manifest: {
                name: 'Agricultural Business Management System',
                short_name: 'AgriBusiness',
                description: 'Agricultural Business Management System - Streamline your agricultural operations with intelligent management solutions',
                theme_color: '#22c55e',
                background_color: '#ffffff',
                display: 'standalone',
                scope: '/',
                start_url: '/',
                icons: [
                    {
                        src: 'pwa-192x192.png',
                        sizes: '192x192',
                        type: 'image/png'
                    },
                    {
                        src: 'pwa-512x512.png',
                        sizes: '512x512',
                        type: 'image/png'
                    }
                ]
            },
            workbox: {
                globPatterns: ['**/*.{js,css,html,ico,png,jpg,svg}'],
                runtimeCaching: [
                    {
                        urlPattern: /^https:\/\/fonts\.googleapis\.com\/.*/i,
                        handler: 'CacheFirst',
                        options: {
                            cacheName: 'google-fonts-cache',
                            expiration: {
                                maxEntries: 10,
                                maxAgeSeconds: 60 * 60 * 24 * 365 // 1 year
                            }
                        }
                    },
                    {
                        urlPattern: /^https:\/\/cdnjs\.cloudflare\.com\/.*/i,
                        handler: 'CacheFirst',
                        options: {
                            cacheName: 'cdnjs-cache',
                            expiration: {
                                maxEntries: 50,
                                maxAgeSeconds: 60 * 60 * 24 * 30 // 30 days
                            }
                        }
                    }
                ]
            }
        }),
        legacy({
            targets: ['defaults', 'not IE 11']
        })
    ],
    build: {
        rollupOptions: {
            external: [
                // Exclude template assets from Vite bundling - use local assets instead
                '/assets/js/jquery-3.6.0.min.js',
                '/assets/js/bootstrap.bundle.min.js',
                '/assets/js/script.js',
                '/assets/css/bootstrap.min.css',
                '/assets/css/style.css',
            ],
            output: {
                manualChunks: {
                    vendor: ['alpinejs', 'axios'],
                    utils: ['sortablejs', 'lazysizes'],
                    charts: ['chart.js'],
                    ui: ['intersection-observer']
                },
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name.split('.');
                    const extType = info[info.length - 1];
                    if (/png|jpe?g|svg|gif|tiff|bmp|ico/i.test(extType)) {
                        return `images/[name]-[hash][extname]`;
                    }
                    if (/css/i.test(extType)) {
                        return `css/[name]-[hash][extname]`;
                    }
                    return `assets/[name]-[hash][extname]`;
                }
            }
        },
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,
                drop_debugger: true,
                pure_funcs: ['console.log', 'console.info'],
                passes: 2
            },
            mangle: {
                safari10: true
            }
        },
        cssMinify: 'esbuild',
        assetsInlineLimit: 8192,
        chunkSizeWarningLimit: 500,
        sourcemap: false,
        reportCompressedSize: false,
    },
    server: {
        hmr: {
            host: 'localhost',
        },
        watch: {
            include: ['resources/**/*', 'public/assets/**/*'],
        },
    },
    css: {
        postcss: {
            plugins: [
                autoprefixer,
                cssnano({
                    preset: 'default',
                }),
            ],
        },
    },
});
