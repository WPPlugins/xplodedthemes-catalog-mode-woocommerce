=== XT Catalog Mode for WooCommerce ===
Contributors: xplodedthemes
Tags: woocommerce catalog mode, catalog mode, hide add to cart, product catalog, disable checkout
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.1.5
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

WooCommerce catalog mode: hide Add to Cart, or close the cart and checkout, while shoppers keep browsing your products and prices.

== Description ==

XT Catalog Mode puts WooCommerce in catalog mode: Add to Cart disappears from the shop, from product pages or from both, and your products, photos and prices stay on show. Use it to present a collection, get ready for a launch, or pause online orders without taking the store down. XT Catalog Mode starts Free, with more in Pro.

**[See the live demo](https://demos.xplodedthemes.com/woo-catalog-mode/)** · **[Plugin page](https://xplodedthemes.com/products/woo-catalog-mode/)**

= What shoppers see =

* The shop grid with products and prices, without Add to Cart buttons.
* Product pages with their photos, price and description, without Add to Cart.
* Optionally, no variation pickers where Add to Cart is hidden.
* With the shop closed, no cart or checkout pages and no cart in the header.
* The same catalog on phones, in the shop grid and on product pages.

= WooCommerce catalog mode, your way =

* Hide Add to Cart on all pages, on shop pages only, or on product pages only.
* Close the shop: every Add to Cart button, the cart and the checkout go away.
* Hide product variations wherever Add to Cart is hidden.
* Choose whether you see catalog mode too while signed in as an administrator, or the full shop.
* One settings screen with a live preview of your own store, search across every setting, and Insights: product pages seen without Add to Cart, per day, with the most viewed products.

= Works with your store =

* Block and classic themes; colours follow your theme's palette and dark mode.
* Block themes too: the Mini-Cart block of the header is hidden when the shop is closed.
* When Add to Cart is hidden on every page, products can't be bought through a direct add to cart link either.
* High-Performance Order Storage (HPOS), WPML and translation-ready.

= Free vs Pro =

Everything above is in the free version, with no time limit and no account needed. [XT Catalog Mode Pro](https://xplodedthemes.com/products/woo-catalog-mode/) adds:

* Hidden prices, with your own label or button in their place.
* Your own buttons in place of Add to Cart, on shop and product pages.
* Catalog mode rules per product, category and tag, and an exclusion list.
* Add to Cart shown instead of hidden, or set product by product.
* Catalog mode for guests only, and rules by country with geolocation.
* The reviews tab hidden from guests.
* The shop closed during the hours or dates you set.
* An inquiry form on product pages, with Contact Form 7, Gravity Forms, WPForms, Ninja Forms and Formidable support, and reCAPTCHA.
* Insights: the products shoppers ask about most.

[Compare Free and Pro, and see pricing](https://xplodedthemes.com/products/woo-catalog-mode/)

= More XT plugins for WooCommerce =

* [XT Floating Cart](https://wordpress.org/plugins/woo-floating-cart-lite/) · [XT Quick View](https://wordpress.org/plugins/xt-woo-quick-view-lite/) · [XT Variation Swatches](https://wordpress.org/plugins/xt-woo-variation-swatches/) · [XT Ajax Add To Cart](https://wordpress.org/plugins/xt-woo-ajax-add-to-cart/) · [XT Points & Rewards](https://wordpress.org/plugins/xt-woo-points-rewards/)

== Installation ==

1. Install and activate WooCommerce.
2. In Plugins > Add New, search for "XT Catalog Mode", install it and activate it.
3. Add to Cart is hidden on every page right away. Open XT Plugins > Catalog Mode to choose where, close the shop or change anything else, with a live preview of your store.

== Frequently Asked Questions ==

= How do I turn on catalog mode in WooCommerce? =

Install XT Catalog Mode and activate it: WooCommerce catalog mode starts at once, with Add to Cart hidden on every page. In XT Plugins > Catalog Mode you choose shop pages only, product pages only, or close the shop completely.

= Can customers still browse products and see prices? =

Yes. Products, photos, descriptions and prices stay visible. Only buying is turned off, where you choose.

= Can I hide Add to Cart only on product pages or only on the shop page? =

Yes. "Add to Cart in catalog mode" has three choices: all pages, the shop page or product pages.

= Will I still see the cart as an administrator? =

By default you see catalog mode like everyone else. Turn off "Catalog mode for administrators" to see the full shop while signed in.

= Can I hide prices or let customers send inquiries? =

Those are in Pro, along with your own buttons, rules per product or category, guest-only and country rules, and opening hours. See the [plugin page](https://xplodedthemes.com/products/woo-catalog-mode/).

= What is in the free version, and what does Pro add? =

The free version hides Add to Cart where you choose, hides variations and can close the cart and checkout. Pro adds hidden prices, custom buttons, inquiry forms and rules for who, where and when. See the [plugin page](https://xplodedthemes.com/products/woo-catalog-mode/).

= Where are my account and licence? =

At https://xplodedthemes.com/my-account/.

== Screenshots ==

1. In catalog mode the shop grid shows products and prices without Add to Cart buttons.
2. Product pages keep their photos, price and description, without Add to Cart.
3. Catalog mode works the same on phones, on product pages and in the shop grid.
4. Hide Add to Cart, close the shop, and choose whether administrators still see the cart button, with a live preview of your store.

== External services ==

This plugin works without any account or outside service. It contacts these services only in the cases below:

* Freemius (optional). The plugin includes the Freemius SDK for an optional usage opt-in, account management, support, licensing and upgrades. It contacts Freemius only when an administrator opts in or opens one of those screens. Depending on the action, Freemius may receive the site address, WordPress, PHP and plugin versions, the administrator's name and email, and purchase or licence data. [Terms](https://freemius.com/terms/), [privacy policy](https://freemius.com/privacy/).
* XplodedThemes news. The XT dashboard shows news that ships with the plugin. Only on sites whose administrator opted in to usage sharing (above), it also reads the latest list once a day from https://xplodedthemes.com/wp-json/xt/v1/announcements. That request sends no site or user data. [Privacy policy](https://xplodedthemes.com/privacy-policy/).

== Changelog ==

= 1.1.5 - 2026-12-22 =
* New: XT Framework 3.0.0.51: the notices of every XT plugin now share one "XT Plugins" card at the top of the WordPress admin, with a count and the name of the plugin each one comes from. Each notice can be dismissed without a reload, and notices from WordPress and other plugins are unchanged
* New: XT dashboard, Browse plugins lists every XT plugin with a link to its page; plugins on WordPress.org install from there in one click
* Fix: the newest XT Framework copy runs whatever order XT plugins load in

= 1.1.4 - 2026-12-08 =
* Security: XT Framework 3.0.0.43. The Plans and Pricing screen no longer acts on redirect messages posted by other websites (one could send the screen to any address, javascript: links included), and the plugin's admin screens now tell the browser to cut the link to a window from another site that opened them.
* New: The first release on XT Framework 3: a new settings screen with a live preview of your shop and product pages, search, a setup guide, the exclusion list, buttons and labels and inquiry form fields in the same place, Insights and Modules. Every saved setting stays exactly as it is.
* Update: Versions 1.1.0 and 1.1.3 below were not released separately; their changes ship in this version.

= 1.1.3 - not released separately =
* Update: The free version now contains only its own features; Pro features are listed by name in "Compare Free and Pro".

= 1.1.0 - not released separately =
* New: A new settings screen with search, a live preview of your shop and product pages, and a short setup guide for new installs. Every saved setting stays exactly as it is; the old settings tabs and their links now open the new screen.
* New: Pro time and date ranges are edited right in the new screen; the inquiry form fields have their own screen, linked from the settings.
* New: Insights: product pages seen without Add to Cart and, in Pro, inquiries sent, with the products behind them.
* New: Modules: switch Insights on or off.
* Update: XT Framework 3.0.0.

= 1.0.10 - 2026-11-08 =
* Fix: On block themes, the custom button and the inquiry form now show on single product pages, both with block-based product templates and with the Classic Template block.
* Update: XT Framework 2.6.0.

= 1.0.9 - 2026-10-31 =
* Update: Minor fixes.

= 1.0.8 - 2026-10-27 =
* Update: Updated to XT Framework 2.5.19: the System Status page no longer contacts How's My SSL or ipify (TLS support and the server IP are read locally), generated CSS is sanitized where it is added to the page, and framework class names now use the XTFW_ prefix (the old names still work).
* Update: The WordPress.org version no longer loads Google Tag Manager during checkout, and picks the newest bundled XT Framework without reordering active plugins.
* Update: Plugin class names now use the XTWCTM_ prefix, and the plugin accessor is xtwctm() (xt_woo_catalog_mode() still works outside the WordPress.org version).
* Update: Added the Requires at least and Requires PHP headers to the main plugin file.

= 1.0.7 - 2026-10-22 =
* Update: Updated to XT Framework 2.5.18: output is escaped where it is printed, translatable strings have translator comments, request input is sanitized, and admin redirects stay on the site. The review request no longer asks for a 5-star rating.
* Update: Settings fields now escape their attributes where they are printed (no change in how they look or work).
* Update: Renamed THIRD-PARTY-NOTICES.md to THIRD-PARTY-NOTICES.txt.

= 1.0.6 - 2026-10-22 =
* Update: Renamed the plugin to XT Catalog Mode for WooCommerce.

= 1.0.5 - 2026-10-21 =
* Update: Updated to XT Framework 2.5.17: System Status IP and TLS lookups are now opt-in, Select2 4.1.0, SelectWoo 1.0.10 and the alpha color picker 3.0.4, the unused Xirki telemetry module removed, and hardened settings preview requests and saved settings values.
* Fix: Custom form field attributes passed as text are now escaped.
* Update: Added the Requires Plugins header for WooCommerce.
* Update: Tested with WordPress 7.1 and WooCommerce 11.2.

= 1.0.4 - 2026-10-21 =
* Update: Updated to XT Framework 2.5.16: the pricing page now shows "/ month" for monthly plans, a corrected annual "Normally" price, annual and lifetime savings badges inside the billing cycle switcher, and a switcher that stays on one row at any screen width.

= 1.0.3 - 2026-09-16 =
* Update: Updated to XT Framework 2.5.15, preventing the "Follow Us" widget from being injected twice in XT admin pages, restoring the Browse Plugins grid layout on modern WordPress, keeping the grid at three columns on very large screens, and updating the bundled SDK.

= 1.0.2 - 2026-07-16 =
* Update: Updated to XT Framework 2.5.14 to prevent first-request fatal errors and repeated upgrade redirects while switching to a newer embedded framework.

= 1.0.1 - 2026-07-16 =
* Update: Updated to XT Framework 2.5.13, preserving generated pricing and Xirki vendor assets during synchronization.
* Update: Added WordPress 7.0.1 and WooCommerce 10.9.4 compatibility.

= 1.0.0 - 2026-03-24 =
* New: Initial release.

[Full changelog on xplodedthemes.com](https://xplodedthemes.com/products/woo-catalog-mode/#changelog)

== Upgrade Notice ==

= 1.1.4 =
The settings move to one screen under XT Plugins > Catalog Mode, with search and a live preview of your shop and product pages. Every saved setting stays exactly as it is.
