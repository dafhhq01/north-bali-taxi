/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "../public_html/**/*.blade.php", // Antisipasi jika ada file view di folder public
    "../public_html/**/*.js",
  ],

  theme: {
    extend: {
      colors: {
        primary: "#000000",
        secondary: "#5e5e5e",

        background: "#f9f9f9",
        "background-pure": "#FFFFFF",
        "background-subtle": "#FAFAFA",

        surface: "#f9f9f9",
        "surface-bright": "#f9f9f9",
        "surface-dim": "#dadada",
        "surface-border": "#E5E5E5",

        "surface-container-lowest": "#ffffff",
        "surface-container-low": "#f3f3f3",
        "surface-container": "#eeeeee",
        "surface-container-high": "#e8e8e8",
        "surface-container-highest": "#e2e2e2",

        "surface-variant": "#e2e2e2",
        "surface-tint": "#5e5e5e",

        "on-background": "#1b1b1b",
        "on-surface": "#1b1b1b",
        "on-surface-variant": "#4c4546",

        "primary-container": "#1b1b1b",
        "primary-fixed": "#e2e2e2",
        "primary-fixed-dim": "#c6c6c6",

        "on-primary": "#ffffff",
        "on-primary-container": "#848484",
        "on-primary-fixed": "#1b1b1b",
        "on-primary-fixed-variant": "#474747",

        "secondary-container": "#e1dfdf",
        "secondary-fixed": "#e4e2e2",
        "secondary-fixed-dim": "#c7c6c6",

        "on-secondary": "#ffffff",
        "on-secondary-container": "#626263",
        "on-secondary-fixed": "#1b1c1c",
        "on-secondary-fixed-variant": "#464747",

        tertiary: "#000000",
        "tertiary-container": "#1b1b1b",
        "tertiary-fixed": "#e2e2e2",
        "tertiary-fixed-dim": "#c6c6c6",

        "on-tertiary": "#ffffff",
        "on-tertiary-container": "#848484",
        "on-tertiary-fixed": "#1b1b1b",
        "on-tertiary-fixed-variant": "#474747",

        outline: "#7e7576",
        "outline-variant": "#cfc4c5",

        error: "#ba1a1a",
        "error-container": "#ffdad6",
        "on-error": "#ffffff",
        "on-error-container": "#93000a",

        "inverse-surface": "#303030",
        "inverse-on-surface": "#f1f1f1",
        "inverse-primary": "#c6c6c6",
      },

      // borderRadius: {
      //   // Mengubah ke 0px agar jika ada sisa class rounded bawaan, dia otomatis tetap kotak tajam
      //   DEFAULT: "0px",
      //   sm: "0px",
      //   md: "0px",
      //   lg: "0px",
      //   xl: "0px",
      //   "2xl": "0px",
      //   "3xl": "0px",
      //   full: "0px", 
      //   editorial: "0px",
      // },

      spacing: {
        "section-v-padding": "160px",
        "margin-side": "64px",
        "grid-gutter": "32px",
        "card-gap": "24px",
      },

      fontFamily: {
        "hero-display": ["Hanken Grotesk", "sans-serif"],
        "headline-xl": ["Hanken Grotesk", "sans-serif"],
        "headline-lg": ["Hanken Grotesk", "sans-serif"],
        "hero-display-mobile": ["Hanken Grotesk", "sans-serif"],

        "body-lg": ["Inter", "sans-serif"],
        "body-md": ["Inter", "sans-serif"],
        "label-caps": ["Inter", "sans-serif"],
      },

      fontSize: {
        "hero-display-mobile": [
          "56px",
          {
            lineHeight: "60px",
            letterSpacing: "-0.03em",
            fontWeight: "600",
          },
        ],
        "hero-display": [
          "96px",
          {
            lineHeight: "104px",
            letterSpacing: "-0.04em",
            fontWeight: "600",
          },
        ],
        "headline-xl": [
          "64px",
          {
            lineHeight: "72px",
            letterSpacing: "-0.02em",
            fontWeight: "600",
          },
        ],
        "headline-lg": [
          "32px",
          {
            lineHeight: "40px",
            letterSpacing: "-0.01em",
            fontWeight: "500",
          },
        ],
        "body-lg": [
          "18px",
          {
            lineHeight: "28px",
            fontWeight: "400",
          },
        ],
        "body-md": [
          "16px",
          {
            lineHeight: "24px",
            fontWeight: "400",
          },
        ],
        "label-caps": [
          "12px",
          {
            lineHeight: "16px",
            letterSpacing: "0.05em",
            fontWeight: "600",
          },
        ],
      },
    },
  },

  plugins: [],
};