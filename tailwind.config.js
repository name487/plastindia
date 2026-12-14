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
        // Website main color (replaces blue-600 / #2563eb on the public site).
        // Change these two values to re-theme the website. Admin is not affected.
        brand: {
          DEFAULT: '#f3dddd',
          dark: '#e8c6c6', // hover state for brand buttons
          text: '#9b4848', // deeper shade of the same pink for text/links (readable on white)
        },
      },
    },
  },
  plugins: [],
}
