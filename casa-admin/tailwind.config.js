/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        'brand-black': '#0D0D0D',
        'off-white': '#FAFAFA',
        accent: '#C8A96E',
        'accent-dark': '#9E7E4A',
      },
      fontFamily: {
        heading: ['"Cormorant Garamond"', 'serif'],
        body: ['"Jost"', 'sans-serif'],
      },
    },
  },
  plugins: [require('@tailwindcss/forms')],
}

