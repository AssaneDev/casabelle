/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        'brand-black': '#0D0D0D',
        'off-white': '#FAFAFA',
        'brand-white': '#FAFAFA',
        'brand-gray-100': '#F5F5F5',
        'brand-gray-200': '#E8E8E8',
        'brand-gray-400': '#ACACAC',
        'brand-gray-600': '#6B6B6B',
        'brand-gray-800': '#2D2D2D',
        accent: '#C8A96E',
        'accent-dark': '#9E7E4A',
        error: '#D94040',
        success: '#2E7D5E',
      },
      fontFamily: {
        heading: ['"Cormorant Garamond"', 'serif'],
        display: ['"Cormorant Garamond"', 'serif'],
        body: ['"Jost"', 'sans-serif'],
        mono: ['"DM Mono"', 'monospace'],
      },
    },
  },
  plugins: [require('@tailwindcss/forms')],
}

