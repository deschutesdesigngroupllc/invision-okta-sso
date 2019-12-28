'use strict';

var path = require('path');
var webpack = require('webpack');

module.exports = {
    context: path.join(__dirname, '/node_modules/auth0-guardian-js'),
    entry: {
        'auth0-guardian': './lib'
    },
    devtool: 'source-map',
    output: {
        path: path.join(__dirname, '/interface/auth0-guardian-js'),
        filename: '[name].js',
        libraryTarget: 'umd',
        library: 'auth0GuardianJS'
    }
};