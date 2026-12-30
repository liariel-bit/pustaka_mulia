import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            // palet diner retro: merah bata, biru, krem
            colors: {
                white: '#ffffff',
                slate: {50:'#ecebe6',100:'#dddcd8',200:'#c4c3c0',300:'#a5a4a2',400:'#6f6e6c',500:'#55544f',600:'#44433f',700:'#33322f',800:'#22211f',900:'#121211'},
                teal: {50:'#e8edfa',100:'#cfd9f4',200:'#a3b6ea',300:'#6e8bdc',400:'#4a6fd0',500:'#2f57bd',600:'#2449a8',700:'#1f3f99',800:'#18327a',900:'#11245a'},
                indigo: {50:'#e8edfa',100:'#cfd9f4',200:'#a3b6ea',300:'#6e8bdc',400:'#4a6fd0',500:'#2f57bd',600:'#2449a8',700:'#1f3f99',800:'#18327a',900:'#11245a'},
                sky: {50:'#e8edfa',100:'#cfd9f4',200:'#a3b6ea',300:'#6e8bdc',400:'#4a6fd0',500:'#2f57bd',600:'#2449a8',700:'#1f3f99',800:'#18327a',900:'#11245a'},
            },
            fontFamily: {
                sans: ['DotGothic16', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
