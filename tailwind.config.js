/**
 * Tailwind CSS build config — Sakinah Journeys (Travel Umroh).
 * Sumber tema design system "Serene Sanctuary Umrah".
 *
 * Build: npm run build:css  →  public/assets/tailwind.build.css
 * (Menggantikan pemakaian Play CDN + public/assets/tailwind-config.js.)
 */
module.exports = {
  darkMode: "class",
  content: [
    "./public/**/*.php",
    "./admin/**/*.php",
    "./app/**/*.php",
    "./index.php",
    "./router.php",
  ],
  theme: {
    extend: {
      colors: {
        "tertiary-container": "#99f6e4",
        "tertiary-fixed-dim": "#5eead4",
        "error": "#ba1a1a",
        "on-error-container": "#93000a",
        "on-tertiary-fixed": "#134e4a",
        "inverse-on-surface": "#f8fafc",
        "primary": "#059669",
        "inverse-primary": "#34d399",
        "outline-variant": "#cfdfd6",
        "tertiary": "#0f766e",
        "on-surface-variant": "#475569",
        "on-surface": "#0f172a",
        "on-secondary": "#ffffff",
        "inverse-surface": "#1e293b",
        "surface-container-lowest": "#ffffff",
        "on-secondary-container": "#92400e",
        "surface-tint": "#059669",
        "on-tertiary-fixed-variant": "#0f766e",
        "on-error": "#ffffff",
        "background": "#ffffff",
        "on-background": "#0f172a",
        "primary-container": "#a7f3d0",
        "surface-container-low": "#f8fdf9",
        "on-primary-fixed": "#064e3b",
        "tertiary-fixed": "#ccfbf1",
        "on-primary": "#ffffff",
        "on-primary-fixed-variant": "#047857",
        "surface-bright": "#ffffff",
        "surface-container-highest": "#dcefe2",
        "surface-dim": "#dce9e2",
        "surface-variant": "#e8f4ec",
        "on-tertiary-container": "#115e59",
        "primary-fixed": "#d1fae5",
        "outline": "#94a3b8",
        "secondary-container": "#fde68a",
        "secondary-fixed-dim": "#fcd34d",
        "error-container": "#f9dedc",
        "surface": "#ffffff",
        "secondary": "#d97706",
        "primary-fixed-dim": "#6ee7b7",
        "on-secondary-fixed": "#451a03",
        "secondary-fixed": "#fde68a",
        "on-secondary-fixed-variant": "#92400e",
        "surface-container-high": "#e7f5eb",
        "on-tertiary": "#ffffff",
        "on-primary-container": "#065f46",
        "surface-container": "#f0fdf4"
      },
      borderRadius: {
        DEFAULT: "0.25rem",
        lg: "0.5rem",
        xl: "0.75rem",
        "2xl": "0.5rem",
        full: "9999px"
      },
      spacing: {
        margin: "1.5rem",
        gutter: "1.5rem",
        "space-lg": "2.25rem",
        "space-xs": "0.375rem",
        "gutter-desktop": "2.5rem",
        "margin-desktop": "4.5rem",
        "space-sm": "0.75rem",
        "space-md": "1.25rem",
        "space-xl": "4rem"
      },
      fontFamily: {
        "display-md-mobile": ["Playfair Display"],
        "display-lg": ["Playfair Display"],
        "headline-lg": ["Playfair Display"],
        "display-lg-mobile": ["Playfair Display"],
        "body-md": ["Plus Jakarta Sans"],
        "label-md": ["Plus Jakarta Sans"],
        "body-sm": ["Plus Jakarta Sans"],
        "headline-md": ["Playfair Display"],
        "display-md": ["Playfair Display"],
        "body-lg": ["Plus Jakarta Sans"],
        "label-sm": ["Plus Jakarta Sans"],
        "headline-sm": ["Playfair Display"]
      },
      fontSize: {
        "display-md-mobile": ["30px", { lineHeight: "38px", letterSpacing: "0em", fontWeight: "400" }],
        "display-lg": ["56px", { lineHeight: "68px", letterSpacing: "-0.015em", fontWeight: "400" }],
        "headline-lg": ["32px", { lineHeight: "42px", letterSpacing: "0em", fontWeight: "500" }],
        "display-lg-mobile": ["38px", { lineHeight: "48px", letterSpacing: "-0.01em", fontWeight: "400" }],
        "body-md": ["16px", { lineHeight: "26px", letterSpacing: "0.01em", fontWeight: "400" }],
        "label-md": ["13px", { lineHeight: "18px", letterSpacing: "0.04em", fontWeight: "500" }],
        "body-sm": ["14px", { lineHeight: "22px", letterSpacing: "0.015em", fontWeight: "400" }],
        "headline-md": ["24px", { lineHeight: "34px", letterSpacing: "0.005em", fontWeight: "500" }],
        "display-md": ["42px", { lineHeight: "52px", letterSpacing: "-0.01em", fontWeight: "400" }],
        "body-lg": ["18px", { lineHeight: "30px", letterSpacing: "0.01em", fontWeight: "400" }],
        "label-sm": ["11px", { lineHeight: "16px", letterSpacing: "0.06em", fontWeight: "600" }],
        "headline-sm": ["20px", { lineHeight: "28px", letterSpacing: "0.01em", fontWeight: "600" }]
      }
    }
  }
};
