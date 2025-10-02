const path = require('path');

const makeEntry = (entries) => {
    const baseDir = './src/modules/';
    return Object.fromEntries(
        entries.map((entryName) => [entryName, path.resolve(__dirname, baseDir, `${entryName}.mjs`)])
    );
};

module.exports = {
    entry: makeEntry([
        'home/min',
    ]),
    output: {
        filename: '[name].bundle.js',
        path: path.resolve(__dirname, 'dist'),
    },
    mode: 'production',
    module: {
        rules: [
            {
                test: /\.mjs$/,
                type: 'javascript/esm'
            }
        ]
    }
};