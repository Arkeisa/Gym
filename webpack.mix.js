const mix = require('laravel-mix');
const path = require('path');

mix.js('resources/js/app.js', 'public/js')
    .js('resources/js/cart.js', 'public/js')
    .js('resources/js/homepage.js', 'public/js')
    .js('resources/js/admin-search.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss'),
    ])
    .autoload({
        'flowbite': ['Flowbite']
    });

if (mix.inProduction()) {
    mix.version();
    mix.webpackConfig({
        devtool: 'source-map',
    });
} else {
    mix.sourceMaps();
    mix.webpackConfig({
        devtool: 'eval-source-map',
    });
}

mix.webpackConfig({
    resolve: {
        alias: {
            'flowbite': path.resolve(__dirname, 'node_modules/flowbite'),
        },
    },
    optimization: {
        splitChunks: {
            cacheGroups: {
                motion: {
                    test: /[\\/]node_modules[\\/](motion|framer-motion|motion-dom|motion-utils|tslib)[\\/]/,
                    name: 'motion',
                    chunks: 'all',
                    enforce: true,
                },
            },
        },
    },
});