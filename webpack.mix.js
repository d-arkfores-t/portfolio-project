const mix = require('laravel-mix');
const path = require('path');
const TerserPlugin = require('terser-webpack-plugin');
const glob = require('glob');
const WebpackObfuscator = require('webpack-obfuscator');

// Helper function to get all files matching a pattern
function getFiles(pattern) {
    return glob.sync(pattern);
}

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

// const adapterFiles = getFiles('public/scorm/refactored/**/*.js')
// console.log(adapterFiles)

mix.js('resources/js/app.js', 'public/js')
    .js('resources/scorm/refactored/adapter/index.js', 'public/js/scorm-adapter.js')
    .js('resources/scorm/refactored/connector/index.js', 'public/js/course-connector.js')
    .js('resources/scorm/return.js', 'public/js/finish.js')
    .babelConfig({
        presets: [
            [
                "@babel/preset-env",
                {
                    "useBuiltIns": "usage",
                    "corejs": 3
                }
            ]
        ],
    })
    .sass('resources/sass/app.scss', 'public/css', {
        implementation: require('dart-sass')
    })
    .vue({
        extractStyles: 'public/css/app.css',
        processCssUrls: false,
        globalStyles: 'resources/sass/app.scss'
    });

mix.webpackConfig({
    module: {
        rules: [
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                        presets: ['@babel/preset-env'],
                    },
                },
            },
        ],
    },
    resolve: {
        alias: {
            '@': path.resolve('resources/sass')
        }
    },
    // optimization: {
    //     minimize: true,
    //     minimizer: [
    //         new TerserPlugin({
    //             terserOptions: {
    //                 compress: {
    //                     drop_console: true,
    //                 },
    //             },
    //         }),
    //     ],
    // },
    // plugins: [
    //     new WebpackObfuscator ({
    //         rotateUnicodeArray: true
    //     }, [])
    // ]
})
