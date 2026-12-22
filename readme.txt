=== Copperquill Catalog Mode & Quote Requests for WooCommerce ===
Contributors: mercuriocreations
Tags: catalog mode, hide price, request a quote, rfq, b2b quote
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires Plugins: woocommerce
WC requires at least: 9.0
WC tested up to: 11.3

Catalog mode for WooCommerce: hide prices and add-to-cart, and add an RFQ form for B2B quote requests that saves every enquiry.

== Description ==

Copperquill Catalog Mode & Quote Requests turns a WooCommerce shop into a product catalog (catalogue). It is for shops that sell on enquiry or inquiry, sell to trade customers, or do not take payment online.

**Free features**

* **Catalog mode.** One switch removes add-to-cart buttons from the shop, product pages and block templates, including the variation dropdowns of variable products, and sends visitors who open the cart or checkout to the shop page. Thank-you and pay-for-order pages keep working for existing orders.
* **Hide prices.** One switch hides product prices, including variable product price ranges. It works with or without catalog mode.
* **Request a quote.** A short form on each product page: name, email, optional phone, message. Each enquiry (or inquiry) is stored as a private "Quote request" under WooCommerce and emailed to the enquiry address (the site admin email by default). The form has a spam trap and a per-connection limit of five enquiries per ten minutes. It keeps only a salted hash of the connection address, for ten minutes.
* **Works on cached pages.** The plugin sets no cookies. Every enquiry carries a WordPress nonce, checked before anything else in the request. A form from a full-page cache whose nonce has expired is refused with a message to reload the page and send it again.
* **Short form, no checkout.** The quote form asks only for name, email, optional phone and a message. It does not touch the cart, checkout or billing fields.
* **No lost enquiries.** Each request is saved as a private Quote request before the notification email is sent, so a mail failure loses nothing.
* **No nag screens, no tracking, no external requests.** The plugin makes no calls to other services.
* **HPOS compatible.** Enquiries are not stored as WooCommerce orders.

**Limits**

* Catalog mode closes the add-to-cart paths that WooCommerce and the block editor expose. Theme-specific cart icons are not always covered. Site owners can hide them with custom CSS.
* The enquiry form appears under the product summary on classic themes, and in place of the add-to-cart block on block themes.
* With hide prices on, the price is removed from product pages and from the Product structured data (schema.org offers). The public Store API (/wp-json/wc/store/v1/products) is WooCommerce's own endpoint and still returns prices.

== More free tools from Copperquill ==

* [Copperquill Min Max Quantity & Minimum Order Amount Rules for WooCommerce](https://wordpress.org/plugins/copperquill-minmax-order-rules-for-woocommerce/): the purchase rules WooCommerce does not give you out of the box.
* [Copperquill Pre-Order Hold & Release Date for WooCommerce](https://wordpress.org/plugins/copperquill-pre-order-hold-for-woocommerce/): take pre-orders on a product with a release date.


== Installation ==

1. Install and activate WooCommerce 9.0 or later (runtime-tested on WooCommerce 11.3.1).
2. Upload the plugin in Plugins > Add New, or use the zip from this page. Activate it.
3. Open WooCommerce > Catalog & Quote. Choose the options you need and enter the enquiry email address.

Clean uninstall: deleting the plugin removes its settings and all stored quote requests.

== Frequently Asked Questions ==

= Is anything locked behind a paid version? =

No. Catalog mode, hide prices and the quote form are included in this plugin, and it shows no upgrade screens.

= Can I translate or rename the "Request a quote" button? =

Yes. Every string is translatable (translate.wordpress.org, or Loco Translate for your own wording).

= Does it work with variable products? =

Yes. With catalog mode on, the variation dropdowns and the Add to cart button are removed from variable product pages on classic themes, and the quote form is shown instead. Block themes replace the add-to-cart block with the form.

= Does it work with page caching? =

Yes, with one condition. Every enquiry, from logged-out and logged-in visitors alike, must carry a valid WordPress nonce. A form served from a full-page cache whose nonce has expired (roughly a day after the page was cached) is refused with a message asking the visitor to reload the product page and send the request again. The honeypot and the rate limit protect the form from spam.

= Are prices hidden from Google and the page source? =

With hide prices on, the price is removed from the product page and from the Product structured data (schema.org offers). The public Store API (/wp-json/wc/store/v1/products) is WooCommerce's own endpoint and still returns prices. This plugin does not change that.

= What if the enquiry email does not arrive? =

Every enquiry is saved under WooCommerce > Quote requests before the email is sent, so no enquiry is lost if mail fails.

= Can I apply catalog mode or price hiding per product or category? =

Not in the settings screen. Developers can use the mcquote_catalog_for_product and mcquote_hide_price_for_product filters.

= How do catalog mode and quote requests work together? =

With catalog mode on, add-to-cart is removed from product pages. If the request-a-quote form is switched on, it appears under the product summary on classic themes and replaces the add-to-cart block on block themes. Cart and checkout redirect to the shop. A quote request is not added to a cart and does not create an order. To hide the form, turn off "Request a quote" under WooCommerce > Catalog & Quote. To restore add-to-cart, turn catalog mode off.

= Where are enquiries and inquiries stored? =

In WooCommerce > Quote requests, as private posts. Only users who can manage WooCommerce can read them. Deleting the plugin deletes them.

= Does it need WooCommerce's own quote or B2B plugin? =

No. It works alone. It does not change prices, tax or shipping.

= Does it work with my theme? =

It uses WooCommerce's own hooks and block filters, so it should work with any theme that follows WooCommerce's templates. It was tested on the default WordPress theme with WordPress 7.2 and WooCommerce 11.3.1. The variable product check ran on the classic product summary, not on a real theme.

= Is this an RFQ or B2B quote form? =

Yes. The quote form takes a request for quote (RFQ) from a trade or B2B buyer. Each enquiry is saved as a private Quote request under WooCommerce and emailed to the enquiry address.

== Screenshots ==

1. Catalog & Quote settings: catalog mode, hide prices, the request-a-quote switch and the enquiry email address.
2. Product page in catalog mode: the add-to-cart button is replaced by the "Request a quote" form.
3. Quote requests under WooCommerce: each enquiry is stored as a private request.

== Changelog ==

= 0.1.4 =
* Security (review of 0.1.3): the enquiry nonce is verified first, for every visitor, before any other request input is read. A missing or expired nonce is refused with a message: nothing is stored and no mail is sent. 0.1.3 skipped the nonce check for logged-out visitors.
* Security: the status notice read from the URL is verified before it is used. Settings are saved through the WordPress Settings API (nonce and capability checked by core).
* Developers: new filters mcquote_show_quote_form (hide the enquiry form for a product) and mcquote_quote_form_fields_html (add markup to the enquiry form). Both default to the current behaviour.
* Settings screen: one plain line at the foot of the page with links to two other free Copperquill plugins. No tracking, no banners.

= 0.1.3 =
* First WordPress.org release: catalog mode, hide prices, and a request-a-quote form on product pages.
* Requires WooCommerce 9.0 or later and PHP 7.4 or later. The lower floors were set from a code review of the WooCommerce hooks and PHP syntax used; runtime tests ran on WordPress 7.2 with WooCommerce 11.3.1 only.
* Classic themes: variable products no longer show the variation dropdowns or a greyed-out Add to cart button in catalog mode. The quote form is shown instead.
* Logged-out enquiries were accepted without a nonce check. Reversed in 0.1.4.
* Hide prices: the price is also left out of the Product structured data (schema.org offers).
