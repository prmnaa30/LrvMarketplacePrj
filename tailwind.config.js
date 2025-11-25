import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

const colors = require("tailwindcss/colors");

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],
    darkMode: "false",

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: "var(--primary-50)",
                    100: "var(--primary-100)",
                    200: "var(--primary-200)",
                    300: "var(--primary-300)",
                    400: "var(--primary-400)",
                    500: "var(--primary-500)",
                    600: "var(--primary-600)",
                    700: "var(--primary-700)",
                    800: "var(--primary-800)",
                    900: "var(--primary-900)",
                },
                secondary: {
                    50: "var(--secondary-50)",
                    100: "var(--secondary-100)",
                    200: "var(--secondary-200)",
                    300: "var(--secondary-300)",
                    400: "var(--secondary-400)",
                    500: "var(--secondary-500)",
                    600: "var(--secondary-600)",
                    700: "var(--secondary-700)",
                    800: "var(--secondary-800)",
                    900: "var(--secondary-900)",
                },
                accent: {
                    50: "var(--accent-50)",
                    100: "var(--accent-100)",
                    200: "var(--accent-200)",
                    300: "var(--accent-300)",
                    400: "var(--accent-400)",
                    500: "var(--accent-500)",
                    600: "var(--accent-600)",
                    700: "var(--accent-700)",
                    800: "var(--accent-800)",
                    900: "var(--accent-900)",
                },
                success: {
                    50: "var(--success-50)",
                    100: "var(--success-100)",
                    200: "var(--success-200)",
                    300: "var(--success-300)",
                    400: "var(--success-400)",
                    500: "var(--success-500)",
                    600: "var(--success-600)",
                    700: "var(--success-700)",
                    800: "var(--success-800)",
                    900: "var(--success-900)",
                },
                warning: {
                    50: "var(--warning-50)",
                    100: "var(--warning-100)",
                    200: "var(--warning-200)",
                    300: "var(--warning-300)",
                    400: "var(--warning-400)",
                    500: "var(--warning-500)",
                    600: "var(--warning-600)",
                    700: "var(--warning-700)",
                    800: "var(--warning-800)",
                    900: "var(--warning-900)",
                },
                danger: {
                    50: "var(--danger-50)",
                    100: "var(--danger-100)",
                    200: "var(--danger-200)",
                    300: "var(--danger-300)",
                    400: "var(--danger-400)",
                    500: "var(--danger-500)",
                    600: "var(--danger-600)",
                    700: "var(--danger-700)",
                    800: "var(--danger-800)",
                    900: "var(--danger-900)",
                },
                surface: {
                    default: "var(--surface-default)",
                    light: "var(--surface-light)",
                    dark: "var(--surface-dark)",
                },
                background: {
                    default: "var(--background-default)",
                    dark: "var(--background-dark)",
                },
                text: {
                    primary: "var(--text-primary)",
                    secondary: "var(--text-secondary)",
                    muted: "var(--text-muted)",
                    light: "var(--text-light)",
                },
            },
        },
    },

    plugins: [forms],
};
