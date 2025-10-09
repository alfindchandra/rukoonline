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
                    50: "#eff6ff", // Warna paling terang
                    100: "#dbeafe",
                    200: "#bfdbfe",
                    300: "#93c5fd",
                    400: "#60a5fa",
                    500: "#3b82f6",
                    // Level 600 adalah yang akan Anda gunakan sebagai default
                    600: "#2563eb", // Ini adalah warna BIRU kustom Anda (misalnya)
                    700: "#1d4ed8",
                    800: "#1e40af",
                    900: "#1e3a8a",
                    950: "#172554", // Warna paling gelap
                },
            },
            fontFamily: {
                sans: ["Inter", "ui-sans-serif", "system-ui", "sans-serif"],
                serif: ["Merriweather", "ui-serif", "Georgia", "serif"],
            },
            boxShadow: {
                "custom-light": "0 2px 4px rgba(0, 0, 0, 0.1)",
                "custom-dark": "0 4px 6px rgba(0, 0, 0, 0.2)",
            },
        },
    },
    plugins: [],
};
