import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import fs from 'fs';
import path from 'path';

export default defineConfig(({ command, mode }) => {

    const isProduction = mode === 'production';
    const env = loadEnv(mode, process.cwd(), '');

    return {
        server: !isProduction ? {
            host: true,
            port: 6060,
            cors: true,
            hmr: {
                host: 'dev.admin.mfc.toolcol.jp',
            },
            https: {
                key: fs.readFileSync('/home/sg/ssl/dev.admin.mfc.toolcol.jp/privkey.pem'),
                cert: fs.readFileSync('/home/sg/ssl/dev.admin.mfc.toolcol.jp/fullchain.pem'),
            },
        } : undefined,

        plugins: [
            laravel({
                input: [
                    'resources/js/admin.js',
                ],
                refresh: true,
                buildDirectory: 'build/admin',
            }),
        ],

        css: {
            preprocessorOptions: {
                scss: {
                    additionalData: `
                        $s3_url: "${env.VITE_AWS_S3_URL || ''}";
                    `
                }
            }
        },

        resolve: {
            alias: {
                '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap'),
                'jquery': path.resolve(__dirname, 'node_modules/jquery/dist/jquery.js')
            }
        }
    }

});
