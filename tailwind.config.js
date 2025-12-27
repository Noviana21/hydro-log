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
            hijau: {
                950: "#0a1a13",
                900: "#0B1F16",
                800: "#0F2D1F",
                700: "#12402A",
                600: "#166738",
                500: "#1B8A4A",
                400: "#34B27A",
                300: "#6EE2B1",
                200: "#A7F3D0",
            },
        },
        },
    },
    plugins: [],
};
