# B2C — Aevana WooCommerce Theme

Production-ready WordPress + WooCommerce theme for **Aevana**, a luxury fashion e-commerce brand.

## Project Structure

```
B2C/
└── aevana-theme/          ← WordPress theme (upload to wp-content/themes/)
    ├── style.css          Theme header (required)
    ├── functions.php
    ├── front-page.php     Homepage
    ├── header.php / footer.php
    ├── template-parts/    Reusable components
    ├── woocommerce/       WooCommerce overrides
    ├── page-templates/    Custom page templates
    ├── assets/css/        Stylesheets
    ├── assets/js/         Vanilla JavaScript
    └── inc/               PHP modules
```

## Requirements

- WordPress 6.0+
- WooCommerce 7.0+
- PHP 8.0+

## Installation

1. Copy `aevana-theme` to your WordPress `wp-content/themes/` directory
2. Activate **Aevana** under Appearance → Themes
3. Install & activate **WooCommerce**
4. Visit **Settings → Permalinks** and click Save
5. Configure sections at **Settings → Aevana**

## Features Implemented

| Area | Status |
|------|--------|
| Design system (colors, typography, spacing) | ✅ |
| Alert bar with carousel | ✅ |
| Sticky header + search drawer | ✅ |
| Mobile drawer + bottom nav | ✅ |
| Homepage (hero, categories, products, festive, Instagram, newsletter) | ✅ |
| Shop page + filter panel + infinite scroll | ✅ |
| Single product page | ✅ |
| Cart + wishlist tabs | ✅ |
| UPI payment + QR code | ✅ |
| Order confirmation | ✅ |
| Admin settings panel | ✅ |
| AJAX (cart, wishlist, filters, search, newsletter) | ✅ |
| Toast notifications | ✅ |

## Page Setup

Create WordPress pages and assign templates:

| Page | Template |
|------|----------|
| About | About Us |
| Contact | Contact |
| UPI Payment | UPI Payment |
| Order Confirmation | Order Confirmation |

Assign **front-page.php** by setting a static homepage under Settings → Reading.

## Development Notes

- Uses WooCommerce APIs (`wc_get_products`, cart fragments, template overrides)
- Vanilla JS only (Swiper.js + QRCode.js via CDN)
- Google Fonts: Cormorant Garamond + Jost
- Wishlist stored in user meta (logged in) or cookie (guests)

## License

GPL v2 or later
