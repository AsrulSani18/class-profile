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
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#024ad8',
                'primary-bright': '#296ef9',
                'primary-deep': '#0e3191',
                'primary-soft': '#c9e0fc',
                canvas: '#ffffff',
                paper: '#ffffff',
                cloud: '#f7f7f7',
                fog: '#e8e8e8',
                steel: '#c2c2c2',
                'bloom-coral': '#ff5050',
                'bloom-rose': '#f9d4d2',
                'storm-mist': '#8ebdce',
                'storm-sea': '#7fadbe',
                'storm-deep': '#356373',
                ink: '#1a1a1a',
                'ink-deep': '#000000',
                'ink-soft': '#292929',
                'on-ink': '#ffffff',
                charcoal: '#3d3d3d',
                graphite: '#636363',
                'bloom-deep': '#b3262b',
                'bloom-wine': '#5a1313',
            },
            borderRadius: {
                none: '0px',
                xs: '2px',
                sm: '3px',
                md: '4px',
                lg: '8px',
                xl: '16px',
                pill: '9999px',
            },
            boxShadow: {
                'soft-lift': '0 2px 8px rgba(26, 26, 26, 0.08)',
                'floating-modal': '0 8px 24px rgba(26, 26, 26, 0.12)',
            },
            fontSize: {
                'display-xxl': ['72px', { lineHeight: '1.0', fontWeight: '500' }],
                'display-xl': ['56px', { lineHeight: '1.0', fontWeight: '500' }],
                'display-lg': ['44px', { lineHeight: '1.0', fontWeight: '500' }],
                'display-md': ['32px', { lineHeight: '1.0', fontWeight: '500' }],
                'display-sm': ['24px', { lineHeight: '1.17', fontWeight: '500' }],
                'display-xs': ['20px', { lineHeight: '1.0', fontWeight: '500' }],
                'body-lg': ['18px', { lineHeight: '1.33', fontWeight: '400' }],
                'body-md': ['16px', { lineHeight: '1.38', fontWeight: '400' }],
                'body-emphasis': ['16px', { lineHeight: '1.38', fontWeight: '500' }],
                'caption-md': ['14px', { lineHeight: '1.5', fontWeight: '400' }],
                'caption-bold': ['14px', { lineHeight: '1.3', fontWeight: '700' }],
                'caption-sm': ['12px', { lineHeight: '1.33', fontWeight: '400' }],
                'price-md': ['24px', { lineHeight: '1.17', fontWeight: '500' }],
            },
            spacing: {
                xxs: '4px',
                xs: '8px',
                sm: '12px',
                md: '16px',
                lg: '20px',
                xl: '24px',
                xxl: '32px',
                section: '80px',
            }
        },
    },

    plugins: [forms],
};
