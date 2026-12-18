=== Top Bar de Acessibilidade ===
Contributors: salexcarvalho
Tags: accessibility, astra, skip links, top bar, access keys
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds an accessibility top bar with skip links and access keys to the header of the Astra theme.

== Description ==

Top Bar de Acessibilidade adds a bar above the header of the **Astra** theme with quick links for keyboard users and optional accessibility tools.

**Features**

* Skip links to content, menu, search, footer and contact page.
* Each link has an `accesskey` (1 to 5) for keyboard navigation.
* Shows the `[darkmysite]` (dark mode switch) and `[wpavefrsz-resizer]` (font resizer) shortcodes when the plugins that provide them are active.
* Displayed only on large screens (Bootstrap-style `d-lg-block` classes).

**Requirements**

* The Astra theme (the bar uses the `astra_header_before` hook).
* The link targets (`#menu-principal`, `#menu-search`, `#rodape`) and the `/fale-conosco` page must exist on your site. The bar markup uses Bootstrap-like classes that your theme or custom CSS must provide.

*Nota (PT-BR):* os textos da barra estão em português do Brasil.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP through **Plugins > Add New**.
2. Activate the plugin through the **Plugins** menu.
3. Make sure the Astra theme is active. Optionally install the dark mode and font resizer plugins that provide the shortcodes.

== Frequently Asked Questions ==

= Does it work with other themes? =

No. It is hooked to `astra_header_before`, which only exists in Astra.

= Why do I not see the dark mode switch or font resizer? =

Those come from other plugins (the `[darkmysite]` and `[wpavefrsz-resizer]` shortcodes). Without them the area stays empty.

= Where do I change the "Fale Conosco" link? =

It points to `/fale-conosco` on your site. Create a page with that slug or change the plugin code.

== Changelog ==

= 1.0 =
* Initial release.
* Output escaped, strings internationalized, contact link built with `home_url()`, shortcodes rendered only when registered.

== Upgrade Notice ==

= 1.0 =
Initial release.
