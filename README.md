# Unice Hair — WordPress WooCommerce Theme

A premium storefront theme for human-hair wig & bundle shops, converted from
a custom design into a fully functional WordPress + WooCommerce theme.

## Requirements

- WordPress 6.0+
- WooCommerce plugin (install & activate from Plugins → Add New before
  activating this theme, otherwise shop features will be hidden)
- PHP 7.4+

## Installation

1. Zip the `unice-hair` folder (already done for you — `unice-hair.zip`).
2. In wp-admin go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload `unice-hair.zip` and click **Activate**.
4. Install & activate **WooCommerce** if you haven't already (Plugins → Add New → search "WooCommerce").
5. Run the WooCommerce setup wizard to create your Shop, Cart, Checkout, and My Account pages.

## What's dynamic vs. what you need to configure

| Section | Behavior |
|---|---|
| Header cart / account / mini-cart drawer | Fully live — pulls real WooCommerce cart data via AJAX (no page reload) |
| "Shop by Category" grid | Automatically pulls your real WooCommerce **Product Categories** (add a category thumbnail in each category's edit screen) |
| "Best Sellers" **and every other product listing** (Shop page, category/tag archives, search results, related & up-sell products) | All use the same card design and behavior — pulls your real **published products**. Simple products get a one-click "Quick Add"; **variable products** (e.g. a wig with Length/Color options) show inline pill selectors right on the card — pick a combination and the price updates live, then "Quick Add" adds that exact variation to the cart with no page reload. This is powered by `woocommerce/content-product.php`, which overrides WooCommerce's default loop template everywhere products are listed |
| "Shop by Texture" | If you add a product attribute named `Texture` (taxonomy `pa_texture`) it will populate automatically; otherwise shows placeholder swatches |
| Announcement bar, hero slider, promo banner text/images, footer tagline, social links, contact info | Editable in **Appearance → Customize** |
| Footer columns (Shop/Help/Company/Contact) | Editable via **Appearance → Widgets** (4 footer widget areas are pre-registered) — add a "Navigation Menu" or "Custom HTML"/"Text" widget to each |
| Primary navigation + mega menu | Build in **Appearance → Menus**, assign to "Primary Menu". Give any top-level item child items and it automatically becomes a 3-column mega-menu dropdown (no extra setup needed) |
| Shop / product / cart / checkout pages | Use WooCommerce's default templates, restyled with this theme's colors/typography/buttons |
| Newsletter form | Front-end only placeholder — connect the form in `footer.php` (`#unice-newsletter-form`) to your email service (Mailchimp, Klaviyo, etc.) via their WordPress plugin or API |
| Wishlist heart icon | Visual toggle only — install a wishlist plugin (e.g. "YITH WooCommerce Wishlist") for real functionality, or ask your developer to wire it up |
| Customer reviews section | Pulls real WooCommerce product reviews once you have some; shows a sample card until then |

## File structure

```
unice-hair/
├── style.css                  Theme header + all design CSS
├── functions.php              Theme setup, menus, widgets, enqueue
├── header.php / footer.php    Global layout, cart drawer, mobile nav
├── front-page.php             Homepage (hero, categories, best sellers, etc.)
├── index.php / archive.php    Blog listing & archives
├── single.php / page.php      Blog post / static page
├── 404.php / sidebar.php / comments.php / searchform.php
├── inc/
│   ├── template-tags.php      Reusable header/footer helper functions
│   ├── woocommerce.php        WooCommerce hooks, cart AJAX fragments
│   ├── customizer.php         Appearance → Customize controls
│   └── class-nav-walkers.php  Mega-menu nav walker
├── woocommerce/
│   ├── cart/mini-cart.php     Cart-drawer template override
│   └── loop/content-product-card.php   Homepage product card
└── js/
    ├── main.js                Hero slider, cart drawer, countdown, etc.
    └── navigation.js          Mobile menu toggle
```

## Notes

- All templates were syntax-checked and smoke-tested against WordPress/WooCommerce
  function stubs to verify they render without fatal errors.
- Colors, fonts, spacing, and every section of the original design were
  preserved 1:1 in `style.css` — only WordPress/WooCommerce-specific
  additions were appended at the bottom of that file.
- No theme screenshot.png was generated — add a 1200×900 PNG named
  `screenshot.png` to the theme root if you'd like a thumbnail in
  Appearance → Themes.

## Technical note: why variable products need a custom AJAX endpoint

WooCommerce's built-in `wc-ajax=add_to_cart` endpoint only ever reads
`product_id` and `quantity` from the request — it does **not** read
`variation_id` or attribute values, even though `WC_Cart::add_to_cart()`
fully supports them. Posting a variation to that endpoint gets silently
ignored, WooCommerce tries to add the parent variable product with no
variation chosen, validation fails, and it responds with *"Please choose
product options by visiting..."* plus a redirect back to the product page.

This theme registers its own endpoint (`unice_ajax_add_to_cart` in
`inc/woocommerce.php`) that properly forwards `variation_id` and the
selected attributes to `WC_Cart::add_to_cart()`, so a variation selected
directly on a product card can actually be added via AJAX. Both
`js/main.js` and the self-contained `woocommerce/loop/content-product-card.php`
use this endpoint.
