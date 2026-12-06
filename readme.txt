=== sudemi Connector ===
Contributors: akacianl
Tags: woocommerce, marketplace, ai, chatgpt, product feed
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.4.16
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Puts your WooCommerce products in front of people who shop by asking an AI assistant such as ChatGPT or Claude.

== Description ==

More and more people shop by asking an AI assistant: "find me a wool scarf under 40 euros, delivered to Germany by Friday". [sudemi](https://sudemi.com) is a shopping service built for that. The assistant searches sudemi, sudemi searches the catalogues of all connected shops at once, and the buyer sees real offers with each shop's own price, stock and delivery cost.

This plugin connects your WooCommerce shop to sudemi. It keeps your catalogue there up to date and brings sudemi's orders, statistics and settings into your WordPress admin.

**You need a free sudemi seller account.** The plugin is free and there is no monthly fee. You create the account when you connect the shop; nothing is sent to sudemi before you press **Connect this shop**.

= What the plugin does =

* **Lists your catalogue on sudemi:** categories, products with their descriptions and specifications, photos, prices, stock and delivery prices. Every variation of a variable product is its own listing with its own price, stock and photo, shown to buyers as one product with a choice of sizes and colours. A text the buyer types (from WooCommerce Product Add-Ons, Advanced Product Fields or PPOM, or the plugin's own setting) is asked on sudemi too.
* **Keeps it current:** a price or stock change is sent the moment you save it, so sudemi and your shop agree within seconds.
* **Checks in every 5 minutes,** so sudemi only shows your products while your shop is online and its prices are current.
* **Dashboard:** sales, orders, average order, what you receive, how often AI assistants showed your products, how often they were opened and put in a cart, for 7, 30 or 90 days, with daily charts, top products and the countries your buyers are in.
* **Products on sudemi:** every product as sudemi holds it, whether buyers can find it and, if not, why, with a switch per product to hide it on sudemi only.
* **Orders:** accept or decline, ship with carrier and tracking, mark delivered, refund, cancel and answer return requests. Every sudemi order is linked to the WooCommerce order it created.
* **Shipping, Payouts, Shop profile and Support** pages, so you rarely need to open the sudemi website.
* **Shows how buyers pay for your products right now** at the top of every sudemi page.

= How buyers pay: two ways =

Which way applies is decided by your Stripe account; you never set it by hand.

**Payment through sudemi (Stripe connected).** The buyer pays in a secure payment page without leaving the conversation with their assistant. Payments are processed by Stripe, a licensed payment provider. sudemi never sees or stores card details. Stripe holds the payment and passes the shop's share on to the shop's own Stripe account; sudemi keeps only its commission.

* The order arrives in WooCommerce with the buyer's name and delivery address, so you can ship it.
* Cost per order, both taken from your payout: Stripe's card processing fee (about 1.5% + 0.25 EUR for a card from the European Economic Area, more for other cards) and sudemi's 1% commission on your own price of each item. Delivery carries no commission.
* Example: a 50.00 EUR order paid with a European card. Stripe's fee is 1.00 EUR and sudemi's commission is 0.50 EUR, so you receive 48.50 EUR.
* On a refund the commission on the refunded amount comes back to you; Stripe does not return its own fee. Declined orders cost nothing. Each month you receive a commission invoice.

**Payment on your own website (Stripe not connected).** Your products are listed anyway, for free. The assistant sends the buyer to your own product page and the buyer pays in your own checkout. sudemi is not involved in the payment and charges no commission, and it passes nothing about the buyer to your shop. The link carries utm_source=sudemi, so these visitors show up in your own analytics.

= Languages =

Every text of the plugin is in 12 languages: English, Arabic, Chinese, Dutch, French, German, Hebrew, Italian, Polish, Russian, Spanish and Turkish (Arabic and Hebrew right to left).

= Security =

When you connect, the plugin creates an Ed25519 key pair on your own server. The private key never leaves your server; sudemi receives only the public half. Every call to sudemi is signed and cannot be replayed. The plugin never asks for your sudemi password. Your company details (legal name, address, country, VAT number) are confirmed once in the sudemi seller portal and are locked afterwards, because a buyer's rights depend on them; the plugin cannot change them.

== External services ==

This plugin connects your shop to sudemi, an online service run by Akacia at https://sudemi.com. The plugin cannot work without it, and it needs a free sudemi seller account. Nothing is sent before you press **Connect this shop**.

All calls go to https://api.sudemi.com over HTTPS. Every call carries your shop's web address and the plugin version, and every call after the connection is signed with your shop's own key. The plugin never sends e-mail and never sends anything about your own customers or your other orders.

* **Connection (claiming the shop).** When you press Connect this shop: your shop's web address, the platform (WooCommerce), the plugin version, the public half of the shop's key, and a proposed profile (the site title and the store country from your WooCommerce settings). Until you have confirmed the shop on sudemi, the plugin asks once a minute whether it is done, with a one-time code. sudemi checks the domain by fetching a one-time token from /.well-known/sudemi-challenge on your shop.
* **Catalogue sync.** Every hour, when sudemi asks for it, and whenever you save a product or its price or stock: your product categories, and for each published product for sale its name, description, link, SKU, barcode, brand, price with VAT, currency, stock, weight, photo links, attributes, delivery prices per country (from your shipping zones), delivery times and the right-of-withdrawal setting. With it the shop details: site title, the Shop profile description, support e-mail and return period, language, currency and the countries you ship to. sudemi downloads the product photos from your shop.
* **Heartbeat.** Every 5 minutes (WP-Cron): a fingerprint of the catalogue (a hash), the number of products, the plugin version and how far the plugin has read sudemi's list of order changes. The answer brings new and changed sudemi orders.
* **Orders.** Only for orders placed through sudemi: accepting or declining (with your reason), shipped with carrier and tracking code, delivered, refunds and cancellations made in WooCommerce, answers to return requests, and what you do on the plugin's Orders, Shipping and Payouts pages. The plugin reads these orders from sudemi, with the buyer's name and delivery address when the buyer paid through sudemi.
* **Statistics.** When you open the Dashboard: the period you chose. sudemi counts searches, views, cart additions and orders; the plugin only reads the totals.
* **Products on sudemi.** When you open the page: the filter, search and page number. The switch per product sends the product's ID and on or off.
* **Shop profile and payment mode.** When you open a sudemi page (at most once a minute): a read of the shop profile and of how buyers pay. Saving the Shop profile page sends the description, support e-mail and return period.
* **Support.** When you open the Support page or send a ticket or reply: the category, subject, message, your admin language and, if you give one, a sudemi order number.
* **Uninstall.** Deleting the plugin asks sudemi to revoke this shop's key.

The Connect Stripe button and the other sudemi links open the sudemi website in your browser; the plugin itself never contacts Stripe.

sudemi terms of use: https://sudemi.com/terms
sudemi privacy statement: https://sudemi.com/privacy

== Installation ==

1. Install and activate the plugin. WooCommerce 8.0 or later must be active.
2. Open **sudemi > Settings** in the WordPress admin menu and press **Connect this shop**.
3. Open the link shown, sign in to your sudemi seller account (creating one is free), and confirm the shop is yours.
4. Your catalogue is sent within a few minutes. Connect Stripe on sudemi when you want buyers to pay through sudemi.

WordPress runs its scheduled tasks (WP-Cron) only when somebody visits the shop, so a quiet shop stops checking in. Ask your host for a real cron job every 5 minutes that calls https://your-shop/wp-cron.php, and add `define( 'DISABLE_WP_CRON', true );` to wp-config.php. If a shop misses three check-ins in a row, its products are taken out of search until it checks in again (nothing is deleted).

Requirements: PHP 8.0 or later with the sodium extension (part of PHP since 7.2 and enabled almost everywhere; the plugin checks it) and HTTPS on the shop's own domain.

== Frequently Asked Questions ==

= Do I need a sudemi account? =

Yes, a sudemi seller account. It is free. You create it or sign in to it when you connect the shop.

= What does it cost? =

The plugin is free and there is no monthly fee. With Stripe connected, each order costs Stripe's card processing fee and sudemi's 1% commission on your own price of the items (not on delivery), both taken from your payout. Payments are processed by Stripe, a licensed payment provider; sudemi never sees or stores card details. Stripe holds the payment and passes the shop's share on to the shop's own Stripe account; sudemi keeps only its commission. Without Stripe connected, your products are listed for free and buyers pay in your own checkout.

= Does this send my customers' data anywhere? =

No. The plugin sends your catalogue and what you do with sudemi orders. It never sends anything about your other orders or your customers, and it never sends e-mail. For orders paid through sudemi, sudemi sends you the buyer's name and delivery address so you can ship. The section External services lists every call.

= What happens when I uninstall the plugin? =

Deactivating stops the sync and the heartbeat but keeps the connection, so you can switch it on again without connecting anew. While it is off, your shop does not check in and its products leave sudemi search until it does again. Deleting the plugin removes the signing key, all plugin settings and the plugin's database table, and asks sudemi to revoke the shop's key, so your products leave sudemi search. Your WooCommerce products and orders are not touched.

= Which buyers will see my products? =

People who ask an AI assistant such as ChatGPT or Claude to find and buy something for them. sudemi shows a product to a buyer only when you have a delivery price for the buyer's country, the product is in stock and your shop is checking in. How a shop is shown in search never depends on which way its buyers pay.

= What does the red or green bar at the top of the sudemi pages mean? =

It shows how buyers pay for your products right now. Red, "Stripe is not connected": your products are listed and buyers pay on your own website; the Connect Stripe button opens the payout page of your sudemi seller account. Green, "Connect Stripe is done": buyers pay through sudemi. Red with a link to support: sudemi has paused the shop while it reviews a restriction from the payment provider.

= What if my host does not have the sodium extension? =

The plugin tells you on its Settings page and does not connect, rather than failing later. Ask your host to enable it; it is part of PHP since 7.2.

= Where do I get help? =

Use the Support page inside the plugin, or the seller guides at https://sudemi.com/docs/en/sellers. Security issues: security@sudemi.com.

== Screenshots ==

1. Dashboard: sales, orders, how often AI assistants showed your products, and daily charts.
2. Products on sudemi: every product as sudemi holds it, whether buyers can find it, and a switch per product.
3. Orders: the orders placed through sudemi, with filters, bulk actions and export.
4. The bar at the top of every sudemi page: Stripe is not connected, so buyers pay on your own website.
5. Settings: the connection, the check-in status and the plugin's options.

== Upgrade Notice ==

= 1.4.16 =
sudemi notices about waiting orders and held catalogue syncs now show only on the dashboard, the WooCommerce screens and the sudemi pages, and you can dismiss them.

= 1.4.15 =
When a catalogue sync leaves out many of your products, sudemi now takes them off sale at once until you decide. The plugin shows this on your WordPress admin screens: how many products are temporarily unavailable, up to ten of their names, and a button to the seller portal.

= 1.4.14 =
When sudemi holds back a catalogue sync that would remove many products, the plugin's log now says where to confirm it: on sudemi.com, seller portal > Selling > Shops & connections > Held catalogue updates.

= 1.4.13 =
The plugin's own "Text the buyer types" can have a price for sudemi buyers (for example 20.00 for a name to print), shown to the buyer as its own amount. sudemi also gets each product's own name, so all sizes and colours show under one name.

= 1.4.12 =
Product descriptions keep their paragraphs, lists and headings on sudemi: they are now sent as HTML, and sudemi keeps only simple formatting.
Orders in another currency than the shop's (for example after changing the shop currency) are booked in their own currency instead of being declined.

= 1.4.11 =
A refund of some units of an item with a once-per-line add-on (gift wrapping, a set-up fee) is now set to exactly what sudemi gives back, so the add-on stays paid until the last unit is refunded.

= 1.4.10 =
Add-ons charged once per order line (a flat fee such as gift wrapping) and add-ons that lower the price per item (a discount) are now offered on sudemi, at exactly your shop's price.

= 1.4.9 =
The Orders page shows why a payout is on hold (an open card dispute, cancellation request or return request).

= 1.4.8 =
After an update, your shipping rules are sent to sudemi right away instead of with the next catalogue sync.

= 1.4.7 =
Shipping: a parcel of several items now costs on sudemi what your own checkout charges (per extra item, free over an amount).

= 1.4.6 =
Product photos: each variation also sends its own photos from popular variation gallery add-ons.

= 1.4.5 =
New orders are no longer confirmed automatically unless you turn it on: each order waits for your answer, with a notice on every admin page.

= 1.4.4 =
Sizes and colours of one product now show to buyers as one product with a choice, and a variation with "Any colour" is sold per colour.

= 1.4.3 =
Clearer WordPress.org description, a list of every call to sudemi (External services), and screenshots. No change in how the plugin works.

== Changelog ==

= 1.4.16 =
* The notices about orders waiting for your answer and about products temporarily unavailable on sudemi now show only on the WordPress dashboard, the WooCommerce screens and the sudemi pages, no longer on every admin screen.
* You can dismiss them. A dismissed notice comes back only when something new happens: a new order waiting for your answer, or a new held catalogue sync. The sudemi menu keeps showing the number of waiting orders.
* The "WooCommerce must be active" notice shows on the plugins screen and the dashboard only.

= 1.4.15 =
* A catalogue sync that leaves out many of your listed products (more than 20% and at least 5, or nearly all of them) is held by sudemi, and the products it left out are now temporarily unavailable on sudemi at once: buyers cannot find or buy them until you decide. The log message says so (it no longer says nothing was changed) and links to the seller portal: Selling > Shops & connections > Held catalogue updates. Choose "Remove these products" if they are gone from your shop, or "Keep my products" to put them back on sale at once. New and changed products from the same sync are already live.
* New notice on your WordPress admin screens while such a decision is open, for users who manage the shop: "14 of 40 products are temporarily unavailable on sudemi", up to ten of their names, and a button to the seller portal. It goes away by itself once you have decided.
* In all twelve languages.

= 1.4.14 =
* A catalogue sync that sudemi holds back (it would remove many of your listed products at once) no longer tells you to contact sudemi support. The log now says where to release it yourself: on sudemi.com, seller portal > Selling > Shops & connections > Held catalogue updates. There you remove those products from sudemi, or keep them if they were removed from your shop by mistake. In all twelve languages.

= 1.4.13 =
* The text the buyer types, set on the product's sudemi tab, can now have a price: "Price for sudemi buyers", next to the text's name, longest length and "Text required". Enter it the way you enter your product prices (with or without tax, as your shop is set up); sudemi adds it, with your tax as your shop shows its prices, to every item for which the buyer types the text, and shows it to the buyer as its own amount (for example a T-shirt at 19.95 plus 20.00 for a name to print). A minus sign gives a discount per item; the item price never goes below 0. Leave it empty and the text stays free, as before. Your own shop's checkout does not charge it: WooCommerce has no price for this setting.
* Orders: the order line is booked at the price the buyer paid on sudemi, the text's price included, with the typed text on the line, as before.
* So you no longer need extra variations (such as "Custom name: Yes") that carry the price of the text: one variation per size and colour, with the text and its price on top.
* Every product is now sent with its own name as well (for a variation: the name of the variable product, without the size or colour), so sudemi shows all the variations of a product under one name.
* Your products are sent again with the next hourly catalogue sync; nothing to do. The new texts in all twelve languages.

= 1.4.12 =
* Product descriptions are sent to sudemi as HTML instead of as text with every tag removed, so buyers see their paragraphs, bullet lists and headings. sudemi keeps only simple formatting (paragraphs, line breaks, lists, bold, italic and two heading sizes) and removes everything else itself: scripts, styles, embedded frames, images, links (their text stays) and every attribute. AI assistants still read the description as plain text.
* Shortcodes and block editor comments are taken out of the description; text written in the classic editor gets its paragraphs the way WordPress shows them on your shop.
* Your products are sent again with the next hourly catalogue sync; nothing to do.

Older versions: see changelog.txt in the plugin folder.
