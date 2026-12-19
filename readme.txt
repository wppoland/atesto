=== Atesto - Social Proof for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, social proof, sales notification, popup, fomo
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.11
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show a small corner popup of recent WooCommerce sales. Real orders only, first name, city and product only, no jQuery, no layout shift.

== Description ==

Atesto shows a small popup in a corner of your storefront that names a recent purchase, for example "Alex from Berlin bought Hoodie 2 hours ago". The popup is built from orders that actually happened, so visitors see real activity rather than invented counters.

Each popup carries two pieces of customer data, the billing first name and the billing city, plus the name of the first product in the order. Surnames, emails, full addresses and order numbers never leave the server. When an order has no first name, Atesto substitutes a word you choose (the default is "Someone").

If there are no completed or processing orders in the last 30 days, Atesto loads nothing at all. No popup, no script, no empty widget.

The front-end script is plain JavaScript with no dependencies. It loads `defer` in the footer, and the popup sits in a fixed corner so it never reflows the page or adds to Cumulative Layout Shift. The order data is cached in a five-minute transient and refreshed when a new order comes in or an order changes status, so a busy storefront does not re-query orders on every page view.

For screen reader users the popup is a `role="status"` region with `aria-live="polite"`, so each notification is announced without grabbing focus. The dismiss button is a real button with a visible focus ring, focus is never trapped, and the styling follows `prefers-reduced-motion` and `prefers-color-scheme: dark`.

What you can configure under WooCommerce -> Atesto:

* On/off master switch
* Which of the four corners the popup appears in
* The fallback word used when an order has no first name
* Initial delay before the first popup, how long each popup stays, and the gap between popups

It declares compatibility with WooCommerce High-Performance Order Storage (HPOS) and the Cart and Checkout blocks.

Source and issue tracker: the code lives at [github.com/wppoland/atesto](https://github.com/wppoland/atesto). Bug reports and patches are welcome there.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Atesto Pro ==

Atesto Pro is a separate paid plugin that extends Atesto.

Included in Atesto:

* Real orders only
* Privacy-safe
* Choose the corner
* Configurable timing
* No jQuery, no layout shift

Atesto Pro adds:

* Recent-review popups
* Privacy-safe
* Minimum-rating filter
* Review window
* Cached feed, real data

The free edition is not a trial and its features stay available without a time limit.

* **Atesto Pro** - [plogins.com/atesto-pro/](https://plogins.com/atesto-pro/)
* **Compare editions and pricing** - [plogins.com/atesto-pro/pricing/](https://plogins.com/atesto-pro/pricing/)
* **PRO documentation** - [plogins.com/atesto-pro/docs/](https://plogins.com/atesto-pro/docs/)

== Installation ==

1. Install and activate WooCommerce 8.0 or later.
2. Upload the `atesto` folder to `/wp-content/plugins/`, or install the zip from Plugins -> Add New -> Upload Plugin.
3. Activate Atesto on the Plugins screen.
4. Open WooCommerce -> Atesto to pick a corner and adjust timing. The defaults are reasonable, so you can leave them as they are.
5. Once you have completed or processing orders from the last 30 days, popups start appearing on the storefront.

== Frequently Asked Questions ==

= Documentation and links =

* **Documentation**: [plogins.com/atesto/docs/](https://plogins.com/atesto/docs/)
* **Plugin page**: [plogins.com/atesto/](https://plogins.com/atesto/)
* **Source code**: [github.com/wppoland/atesto](https://github.com/wppoland/atesto)
* **Bug reports and feature requests**: [github.com/wppoland/atesto/issues](https://github.com/wppoland/atesto/issues)


= Does it show fake sales? =

No. Every popup comes from a real WooCommerce order. With no qualifying orders, nothing is shown.

= What customer data ends up in the browser? =

Only the billing first name and billing city, together with the name of the first product in the order. Surnames, emails, addresses and order numbers stay on the server and are never sent to the page.

= Which orders does it use? =

Up to the 40 most recent orders with the status "completed" or "processing", limited to roughly the last 30 days.

= Will it slow my store down or shift the layout? =

The script is small, dependency-free, and deferred to the footer; the order data is cached in a five-minute transient and refreshed on new orders; and the popup is pinned to a corner, so it does not move other content. There is no measurable layout shift.

= Is it usable with a screen reader or keyboard? =

Yes. Notifications are announced through an `aria-live` region, the dismiss button is keyboard reachable with a visible focus ring, focus is never trapped, and animation is dropped when `prefers-reduced-motion` is set.

= How do I remove everything on uninstall? =

Deleting Atesto from the Plugins screen removes its two options (`proof_settings` and `proof_db_version`) and the cached feed. It creates no custom tables and does not touch your order data.


= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== External Services ==

Atesto does not contact any external service. The popups are built from your own WooCommerce orders and the data stays on your site.

== Screenshots ==

1. Recent purchase notification in the corner of the shop page.
2. Settings under WooCommerce > Atesto: placement, popup content and timing.
3. The notification on a phone.

== Translations ==

Atesto is fully translatable and ships the `atesto.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Atesto stores its settings in your WordPress database and shows visitors the billing first name, billing city and first product of recent orders in a popup, built from your WooCommerce orders; it sets no cookies and sends no data off-site.

Full details: [plogins.com/atesto/privacy/](https://plogins.com/atesto/privacy/)

== Changelog ==

= 1.1.11 =
* Fixed: the readme said the popup shows only first name and city. It also shows the first product of the order. Wording corrected everywhere.

= 1.1.10 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.9 =
* PRO notice on the settings screen: cards corrected to what the PRO plugin does, and plainer wording.

= 1.1.8 =
* The PRO notice on the settings screen describes each PRO feature the way the PRO plugin ships it.

= 1.1.7 =
* Popup items can carry a type. A review item (from Atesto Pro 1.0.18) reads "Sophie rated Hoodie" instead of "bought".

= 1.1.6 =
* Plugins list shows a shortcut to the settings screen.

= 1.1.5 =
* Privacy: the popup data in the page source no longer carries the exact time of each order. Only the first name, city, product and the "time ago" text the popup shows are sent.

= 1.1.4 =
* Fixed: deleting the plugin on a multisite network now removes its settings and cached feed from every site, not only the main one.

= 1.1.3 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.2 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.1 =
* The settings screen is reachable by a shop manager, but saving it went through options.php, which checks manage_options. A shop manager could fill the form in and be told they were not allowed to manage options for this site. Saving now uses the same capability as the menu.
* The sidebar upgrade promo follows the banner's dismissal, so dismissing it no longer leaves a permanent advert on the screen.

= 1.1.0 =
* Renamed to Atesto. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Atesto is Esperanto for a testimony. The text domain follows the name; the stored data, the settings and every hook are unchanged.

= 1.0.13 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.12 =
* Fixed: the fallback name shown when an order has no first name was always the English word "Someone", in every language. It sat in a configuration file, where a translation can never reach it, and the translated fallback next to it could never run. Shops that set their own wording are unaffected.

= 1.0.11 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.10 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.9 =
* Renamed to Plogins Proof - Social Proof for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.8 =
* Removed the "Tested up to" header from the main PHP file. It belongs in readme.txt only, where it is already declared; present in both, the header can override the readme and show a compatibility version that was never intended.

= 1.0.7 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.6 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.1 =
* Renamed to Plogins Proof for WooCommerce for a more distinctive plugin name.

= 0.1.0 =
* First release: corner popups built from recent completed and processing orders, showing first name and city only. Configurable corner, fallback name and timing (delay, display time, interval). HPOS and Cart/Checkout blocks compatible.
