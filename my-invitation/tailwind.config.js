/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        'wedding-gold': '#d4af37',
        'wedding-cream': '#fdfbf7',
      },
      fontFamily: {
        'wedding-title': ['"Great Vibes"', 'cursive'],
        'wedding-body': ['Montserrat', 'sans-serif'],
      }
    },
  },
  plugins: [],
}