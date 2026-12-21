# Business Starter: a WordPress theme built from scratch

> Example code I built to show my approach. Client code stays private.

A classic PHP WordPress theme for small business sites, built from scratch on Bootstrap 5. No page builder and no starter-theme framework: every template, the navigation walker, the Customizer options and the WooCommerce support are written from scratch for this theme.

![Front page](docs/home.png)

## What it shows

- **Template hierarchy:** `front-page.php`, `page.php`, `single.php`, `archive.php`, `search.php`, `404.php`, `index.php`, `woocommerce.php`, with shared parts in `template-parts/`.
- **Customizer:** one "Business Starter" panel with colours, top bar and contact details, header button, front page hero, services, testimonials, call to action, footer text and social links. Every setting has a default and its own sanitize callback.
- **Bootstrap 5 navigation:** a custom `Walker_Nav_Menu` that outputs Bootstrap markup with dropdowns, `aria-current` on the current page and a page-list fallback when no menu is set.
- **Front page sections:** hero, the page's own content, three service cards (pages you pick in the Customizer), testimonials and a call-to-action band. Each section can be switched off.
- **Blog:** card grid, sidebar, Bootstrap pagination, breadcrumbs, single post with author box, previous/next links, related posts by category and comments.
- **WooCommerce support:** theme support with gallery zoom/lightbox/slider, 3-column grid, Bootstrap buttons, breadcrumbs, related products, and a header cart count that updates by AJAX after "Add to cart". The shop stylesheet loads only on shop pages.
- **Responsive and accessible:** mobile menu, skip link, visible focus, screen-reader labels, reduced-motion support.
- **Performance:** Bootstrap is bundled (no CDN), scripts are deferred, `comment-reply` loads only where needed, and colours are passed as CSS variables instead of extra stylesheets.
- **Security:** everything printed is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`); every Customizer value is sanitized on save.
- **Translation-ready:** text domain `business-starter`.

| Single post | Product page |
|---|---|
| ![Single post](docs/post.png) | ![Product](docs/product.png) |

## Install

1. Download this repository as a ZIP (Code → Download ZIP).
2. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, upload the ZIP and activate it.
3. Optional set-up:
   - **Settings → Reading:** set a static front page to get the sections layout.
   - **Appearance → Menus:** assign a menu to "Primary menu" (dropdowns work up to two levels).
   - **Appearance → Customize → Business Starter:** colours, contact details, hero, services, testimonials and call to action.

Requires WordPress 6.2+ and PHP 7.4+. Tested on WordPress 7.2 with WooCommerce 11.4.

## Files

```
functions.php              loads the files below
inc/setup.php              theme supports, menus, image sizes, widget areas
inc/enqueue.php            styles and scripts, Customizer colours as CSS variables
inc/customizer.php         panel, sections, settings, defaults, bizst_mod() helper
inc/class-bizst-nav-walker.php   Bootstrap 5 menu walker + fallback
inc/template-tags.php      posted on, pagination, breadcrumbs, social links, related posts
inc/woocommerce.php        WooCommerce support (loaded only when WooCommerce is active)
template-parts/            post card, empty state, blog loop, front page sections
assets/css/                theme.css, woocommerce.css, editor.css
assets/js/theme.js         sticky header shadow, back to top, close mobile menu on # links
assets/vendor/bootstrap/   Bootstrap 5.3.9 (MIT)
```

## Hooks for developers

- `bizst_defaults` filter: change any default setting (for example the hero text) from a child theme.
- `bizst_content_width` filter: change the content width.
- Normal WordPress and WooCommerce hooks work everywhere; there are no hard-coded template overrides.

## What I'd add next

- A block pattern set so the front page sections can also be built in the editor.
- Selective refresh for the front page sections in the Customizer.
- Dark mode using Bootstrap's colour modes.

## Credits

- [Bootstrap](https://getbootstrap.com/) 5.3.9, MIT License.
- Theme code: GPL-2.0-or-later.

Built by [Amit Jyoti Shaw](https://amitjyotishaw.com), PHP and WordPress developer.
