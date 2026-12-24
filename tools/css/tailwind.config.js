const path = require('path');

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    path.resolve(__dirname, '../../framework/src/**/*.php'),
    path.resolve(__dirname, '../../packages/*/src/**/*.php'),
    path.resolve(__dirname, '../../website/**/*.php'),
    path.resolve(__dirname, '../../starters/**/*.php'),
    path.resolve(__dirname, './safelist.txt'),
  ],
  safelist: require('./safelist.json'),
  darkMode: ['variant', [
    '&:where(.dark, .dark *)',
    '&:where([data-theme="dark"], [data-theme="dark"] *)',
  ]],
  theme: { extend: {} },
  plugins: [],
};
