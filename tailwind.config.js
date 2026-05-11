/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'marine-dark': '#0a1928',
        'marine-deep': '#0d2b3e',
        'accent-cyan': '#00d4ff',
        'accent-purple': '#7c3aed',
      }
    },
  },
  plugins: [],
}