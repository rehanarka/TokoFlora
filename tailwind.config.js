/** @type {import('tailwindcss').Config} */
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./public/**/*.html", // Tambahan untuk preview html manual
  ],
  theme: {
    extend: {
      fontFamily: {
        playfair: ['"Playfair Display"', 'serif'],
        boska: ['"Boska"', 'serif'],
        clash: ['"Clash Display"', 'sans-serif'],
      },
      keyframes: {
        'fade-up': {
          '0%': { opacity: '0', transform: 'translateY(40px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        'slide-x': {
          '0%, 100%': { transform: 'translateX(0)' },
          '50%': { transform: 'translateX(30px)' },
        },
        'glow': {
          '0%, 100%': { filter: 'drop-shadow(0 0 10px rgba(255, 255, 255, 0.5))' },
          '50%': { filter: 'drop-shadow(0 0 20px rgba(255, 255, 255, 0.9))' },
        },
        asap: {
          '0%': { transform: 'translateX(-300px)', opacity: '0.7' },
          '100%': { transform: 'translateX(100vw)', opacity: '0' },
        },
        'pesawat' : {
          '0%': {
            transform: 'translateX(-300px) rotate(45deg)',
          },
          '100%': {
            transform: 'translateX(100vw) rotate(45deg)',
          },
          'wavePulse' : {
          '0%, 100%': { transform: 'scaleY(0.3)' },
          '50%': { transform: 'scaleY(1)' },
          },
        },
        blob1: {
          '0%, 100%': { transform: 'translate(0, 0)' },
          '50%': { transform: 'translate(20px, -30px)' },
        },
        blob2: {
          '0%, 100%': { transform: 'translate(0, 0)' },
          '50%': { transform: 'translate(-40px, 20px)' },
          },
        blob3: {
          '0%, 100%': { transform: 'translate(0, 0)' },
          '50%': { transform: 'translate(30px, 30px)' },
        },
        marquee: {
          '0%': { transform: 'translateX(-100%)' },
          '100%': { transform: 'translateX(100%)' },
        },
        marquee: {
          '0%': { transform: 'translateX(0)' },
          '100%': { transform: 'translateX(-100%)' },
        },
        marquee2: {
          '0%': { transform: 'translateX(0)' },
          '100%': { transform: 'translateX(200%)' },
        },
        scroll: {
          '0%': { transform: 'translateX(0)' },
          '100%': { transform: 'translateX(-50%)' },
        },
      },
    },
      animation: {
        'wavePulse' : 'wavePulse 4s ease-in-out infinite',
        'pesawat': 'pesawat 6s linear infinite',
        'asap': 'asap 6s linear infinite',
        'fade-up': 'fade-up 1.5s ease-out forwards',
        'slide-x': 'slide-x 3s ease-in-out infinite',
        'glow': 'glow 2s ease-in-out infinite',
        'blob1': 'blob1 10s ease-in-out infinite',
        'blob2': 'blob2 12s ease-in-out infinite',
        'blob3': 'blob3 15s ease-in-out infinite',
        'marquee': 'marquee 0s linear infinite',
        'marquee2': 'marquee2 12s linear infinite',
        'scroll': 'scroll 20s linear infinite',
      },
  },
  plugins: [],
}