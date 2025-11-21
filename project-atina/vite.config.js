import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),

        VitePWA({
            registerType: 'autoUpdate',
            injectRegister: false, // Kita register manual di app.blade.php
            manifest: {
                name: 'Aplikasi Inspeksi Atina',
                short_name: 'Atina Inspeksi',
                description: 'Aplikasi untuk registrasi dan inspeksi offline.',
                theme_color: '#ffffff',
                icons: [
                    { src: '/icon-192x192.png', sizes: '192x192', type: 'image/png' },
                    { src: '/icon-512x512.png', sizes: '512x512', type: 'image/png' }
                ]
            },

            // Hentikan plugin agar tidak otomatis memasukkan aset manifest
            includeAssets: [],

            workbox: {
                navigateFallback: null,
                inlineWorkboxRuntime: true,
                globPatterns: [], // Kita tidak pakai pre-cache global

                runtimeCaching: [

                    // --- ▼▼ INI TAMBAHANNYA ▼▼ ---
                    // ATURAN 5: (BARU) Cache untuk User-Generated Content (Foto Profil di /storage)
                    {
                        urlPattern: ({ url }) => url.pathname.startsWith('/storage/'),
                        handler: 'StaleWhileRevalidate',
                        options: {
                            cacheName: 'user-storage-cache',
                            expiration: { maxAgeSeconds: 60 * 60 * 24 * 30 } // 30 hari
                        },
                    },
                    // --- ▲▲ AKHIR TAMBAHAN ▲▲ ---

                    // ATURAN 1: Aset Lokal (CSS, JS, Font dari /build atau /assets)
                    {
                        urlPattern: ({ url }) => {
                            return url.pathname.startsWith('/asset/') ||
                                   url.pathname.startsWith('/assets/') ||
                                   url.pathname.startsWith('/js/') ||
                                   url.pathname.startsWith('/build/');
                        },
                        handler: 'StaleWhileRevalidate',
                        options: {
                            cacheName: 'local-assets-cache',
                            expiration: { maxAgeSeconds: 60 * 60 * 24 * 30 } // 30 hari
                        },
                    },

                    // ATURAN 2: Aset CDN (Font, jQuery, SweetAlert, dll)
                    {
                        urlPattern: ({ url }) =>
                            url.origin === 'https://cdnjs.cloudflare.com' ||
                            url.origin === 'https://cdn.jsdelivr.net' ||
                            url.origin === 'https://fonts.gstatic.com' ||
                            url.origin === 'https://fonts.googleapis.com',
                        handler: 'StaleWhileRevalidate',
                        options: {
                            cacheName: 'cdn-assets-cache',
                            expiration: { maxAgeSeconds: 60 * 60 * 24 * 30 } // 30 hari
                        },
                    },

                    // ATURAN 3: Form Offline (Registrasi & Inspeksi)
                    {
                        urlPattern: ({ url, request }) =>
                            (request.destination === 'document' ||
                             request.headers.get('Accept').includes('text/html')) &&
                            (url.pathname.startsWith('/registration/') ||
                             url.pathname.startsWith('/inspeksi/')),
                        handler: 'StaleWhileRevalidate', // Muat cepat dari cache, lalu update
                        options: {
                            cacheName: 'offline-forms-cache',
                            expiration: { maxAgeSeconds: 60 * 60 * 24 * 7 }, // 7 hari
                            matchOptions: { ignoreSearch: true }
                        },
                    },

                    // ATURAN 4: Halaman Dinamis Lainnya (Dashboard, List, dll)
                    {
                        urlPattern: ({ url, request }) =>
                            (request.destination === 'document' ||
                             request.headers.get('Accept').includes('text/html')) &&
                            !url.pathname.startsWith('/login') && // Jangan cache halaman login
                            !url.pathname.startsWith('/registration/') && // Sudah di Aturan 3
                            !url.pathname.startsWith('/inspeksi/'), // Sudah di Aturan 3
                        handler: 'NetworkFirst', // Selalu coba Network dulu!
                        options: {
                            cacheName: 'app-pages-cache',
                            expiration: { maxAgeSeconds: 60 * 60 * 24 * 7 }, // 7 hari
                            matchOptions: { ignoreSearch: true }
                        },
                    },
                ]
            }
        })
    ],
});
