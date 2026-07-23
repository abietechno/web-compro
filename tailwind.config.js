/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './*.tsx',
    './*.ts',
    './pages/**/*.{tsx,ts}',
    './components/**/*.{tsx,ts}',
    './hooks/**/*.{tsx,ts}',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans:    ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
        heading: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
        mono:    ['Roboto Mono', 'monospace'],
      },
      colors: {
        'menara-dark': {
          DEFAULT: '#1a1a1a',
          50:  '#f0f0f0',
          100: '#e0e0e0',
          200: '#c2c2c2',
          300: '#a3a3a3',
          400: '#858585',
          500: '#666666',
          600: '#4d4d4d',
          700: '#333333',
          800: '#1a1a1a',
          900: '#0d0d0d',
        },
        'menara-red': {
          DEFAULT: '#f44336',
          50:  '#fef2f2',
          100: '#fee2e2',
          200: '#fecaca',
          300: '#fca5a5',
          400: '#f87171',
          500: '#ef4444',
          600: '#dc2626',
          700: '#f44336',
          800: '#991b1b',
          900: '#7f1d1d',
        },
        'menara-gold': {
          DEFAULT: '#c5a47e',
          50:  '#fdfaf6',
          100: '#faf2e8',
          200: '#f2e2cf',
          300: '#e9d2b6',
          400: '#e1c29e',
          500: '#d8b285',
          600: '#c5a47e',
          700: '#ab8a6a',
          800: '#8f7256',
          900: '#725a43',
        },
        'menara-light': {
          DEFAULT: '#f8f8f8',
          100: '#ffffff',
          200: '#f8f8f8',
          300: '#e9e9e9',
        },
      },
      animation: {
        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
        'fade-in':    'fadeIn 0.5s ease-out forwards',
      },
      keyframes: {
        fadeInUp: {
          '0%':   { opacity: '0', transform: 'translateY(20px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          '0%':   { opacity: '0' },
          '100%': { opacity: '1' },
        },
      },
    },
  },
  plugins: [],
};
