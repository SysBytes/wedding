const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

// mix.js('resources/js/app.js', 'public/js')
//     .sass('resources/sass/app.scss', 'public/css')
//     .sourceMaps();

mix
    /* CSS */
    .sass('resources/sass/main.scss', 'public/css/styles.css')
    .sass('resources/sass/app.scss', 'public/css/app.css')

    /* JS */
    .js('resources/js/app.js', 'public/js/app.js')
    .js('resources/js/codebase/app.js', 'public/js/codebase.app.js')

    /* Page JS */
    .js('resources/js/pages/tables_datatables.js', 'public/js/pages/tables_datatables.js')

    /* Tools */
    .browserSync('yeyamemo.test')
    .disableNotifications()

    /* Options */
    .options({
        processCssUrls: false
    });
