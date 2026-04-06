<?php
/**
 * Diesel Marketplace - Design System CSS
 * Migrated from WPCode Snippet #22
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function() {
?>
<style id="dm-design-system">
:root {
  /* Spacing (8px grid) */
  --dm-space-3xs: 4px;
  --dm-space-2xs: 8px;
  --dm-space-xs: 12px;
  --dm-space-sm: 16px;
  --dm-space-md: 24px;
  --dm-space-lg: 32px;
  --dm-space-xl: 48px;
  --dm-space-2xl: 64px;
  --dm-space-3xl: 96px;

  /* Surfaces (elevation) */
  --dm-bg: #050505;
  --dm-bg2: #0C0C0C;
  --dm-card: #181818;
  --dm-card-hover: #1F1F1F;
  --dm-card-elevated: #222222;
  --dm-border: #2A2A2A;
  --dm-border-light: #333333;
  --dm-border-bright: #444444;

  /* Text */
  --dm-text: #FFFFFF;
  --dm-text2: #CCCCCC;
  --dm-text-muted: #888888;
  --dm-text-disabled: #555555;

  /* Brand */
  --dm-red: #C41230;
  --dm-red-dark: #9E0E27;
  --dm-red-light: #E8344F;
  --dm-red-glow: rgba(196, 18, 48, 0.15);

  /* Typography (golden ratio scale) */
  --dm-font-xs: 13px;
  --dm-font-sm: 15px;
  --dm-font-md: 18px;
  --dm-font-lg: 24px;
  --dm-font-xl: 39px;
  --dm-font-2xl: 63px;

  /* Layout */
  --dm-max-width: 1280px;
  --dm-sidebar-width: 31%;
  --dm-content-width: 69%;
  --dm-radius: 12px;
  --dm-radius-sm: 8px;

  /* Motion */
  --dm-transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  --dm-shadow: 0 4px 24px rgba(0, 0, 0, 0.5);
  --dm-shadow-hover: 0 16px 48px rgba(196, 18, 48, 0.12);
}

/* === DARK THEME BASE === */
body {
  background-color: var(--dm-bg) !important;
  color: var(--dm-text2) !important;
  font-family: 'Inter', sans-serif !important;
  font-size: var(--dm-font-sm) !important;
  line-height: 1.5 !important;
}

/* Headings */
h1, h2, h3, h4, h5, h6,
.elementor-heading-title {
  font-family: 'Oswald', sans-serif !important;
  color: var(--dm-text) !important;
  letter-spacing: 1px;
}

h1, .elementor-size-xxl { font-size: var(--dm-font-2xl) !important; font-weight: 700 !important; }
h2, .elementor-size-xl { font-size: var(--dm-font-xl) !important; font-weight: 700 !important; }
h3, .elementor-size-lg { font-size: var(--dm-font-lg) !important; font-weight: 700 !important; }
h4, .elementor-size-md { font-size: var(--dm-font-md) !important; font-weight: 600 !important; }

/* Links */
a { color: var(--dm-red) !important; transition: var(--dm-transition); }
a:hover { color: var(--dm-red-light) !important; }

/* Primary CTA Button */
.elementor-button,
.btn-primary,
button[type="submit"] {
  background-color: var(--dm-red) !important;
  color: #FFFFFF !important;
  border: none !important;
  border-radius: var(--dm-radius-sm) !important;
  font-family: 'Oswald', sans-serif !important;
  font-weight: 500 !important;
  font-size: 14px !important;
  text-transform: uppercase !important;
  letter-spacing: 1.5px !important;
  padding: 14px 32px !important;
  min-height: 48px !important;
  transition: var(--dm-transition) !important;
}

.elementor-button:hover,
.btn-primary:hover {
  background-color: var(--dm-red-light) !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 8px 24px rgba(196,18,48,0.35) !important;
}

/* Cards */
.elementor-column,
.stm-listing-card,
.listing-card {
  background-color: var(--dm-card) !important;
  border: 1px solid var(--dm-border) !important;
  border-radius: var(--dm-radius) !important;
  transition: var(--dm-transition) !important;
}

/* Section backgrounds */
.elementor-section,
.elementor-container {
  background-color: transparent !important;
}

/* Google Fonts Import */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Oswald:wght@400;500;600;700&display=swap');

</style>
<?php
}, 5);
