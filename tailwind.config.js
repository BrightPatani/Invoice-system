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
        primary: {
          500: '#003686',
          600: '#002a66',
        },
        accent: {
          500: '#FF6701',
          600: '#e55a01',
        }
      }
    },
  },
  plugins: [],
}