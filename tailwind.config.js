import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Support/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                pinus: {
                    DEFAULT: '#1E7A66',
                    dark: '#155C4D',
                    soft: '#E3F5EF',
                },
                kertas: {
                    DEFAULT: '#FAF8F3',
                    gading: '#F1ECE1',
                    putih: '#FFFFFF',
                    garis: '#E2DDD2',
                },
                tinta: {
                    DEFAULT: '#1F292E',
                    abu: '#526066',
                },
                tanah: {
                    DEFAULT: '#F4A62A',
                    tua: '#A86407',
                    soft: '#FFF4DC',
                },
                terakota: {
                    DEFAULT: '#EA6A47',
                    dark: '#B84323',
                    soft: '#FEECE6',
                },
                langit: {
                    DEFAULT: '#2B8CBE',
                    dark: '#1C658C',
                    soft: '#E4F3FB',
                },
                daun: {
                    DEFAULT: '#3BA160',
                    soft: '#E5F6EC',
                },
                beri: {
                    DEFAULT: '#8B5E9B',
                    soft: '#F4ECF7',
                },
                status: {
                    tersedia: '#1F7A4D',
                    tersediaBg: '#E3F5EB',
                    kosong: '#B5670B',
                    kosongBg: '#FFF2DC',
                    terbatas: '#C43E32',
                    terbatasBg: '#FDE8E6',
                },
            },
            fontFamily: {
                serif: ['"Bricolage Grotesque"', 'Georgia', ...defaultTheme.fontFamily.serif],
                sans: ['"Onest"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                buku: '0 4px 14px -2px rgba(31, 41, 46, 0.07), 0 1px 3px 0 rgba(31, 41, 46, 0.05)',
                'buku-hover': '0 10px 24px -4px rgba(31, 41, 46, 0.12)',
            },
        },
    },
    plugins: [forms],
};
