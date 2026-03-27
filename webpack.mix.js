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

mix.js('resources/js/app.js', 'public/js')
    .react()
    .sass('resources/sass/app.scss', 'public/css')
    .options({
        processCssUrls: false, // Disable URL processing for better performance
        postCss: [
            require('autoprefixer'),
        ],
    })
    .minify('public/js/app.js') // Minify JavaScript in production
    .minify('public/css/app.css'); // Minify CSS in production

// Enable source maps in development only
if (!mix.inProduction()) {
    mix.sourceMaps();
}
