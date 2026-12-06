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

= 1.4.11 =
* Refunds: when a WooCommerce refund names units of an item that has an add-on charged once for the whole line, it is sent to sudemi by line, whatever amount the refund form filled in. WooCommerce's form fills in the line total divided by the quantity, which holds a share of the add-on; sudemi gives back the units at the price paid and the add-on only with the last unit of the item. The shop's refund is set to that amount before it is saved (with an order note naming both amounts), so your books and the buyer's money agree. Example: 3 mugs at 10.50 with gift wrap 3.00 once; refunding 1 mug is 10.50, not 11.50.
* Such a refund that also holds shipping or another amount is not saved: the refund form says what sudemi gives back for the units and asks for the rest as a separate refund without quantities. A refund of an amount without quantities is sent as before.

= 1.4.10 =
* Add-ons charged once per order line are offered on sudemi: Product Add-Ons "flat fee", Advanced Product Fields "fixed", PPOM "fixed fee" and YITH "sell individually". sudemi charges the fee once for the whole line, whatever the quantity (gift wrap 3.00 for 3 mugs is 3.00, not 9.00). Before, they were left out and reported as addon_flat_fee.
* Add-ons that lower the price per item (a negative price, a YITH "decrease", a negative percentage) are offered as a discount on every unit; the unit price never goes below 0. Before, they were left out and reported as addon_negative_price.
* A discount charged once per order line cannot be taken by sudemi: it is still left out and reported (addon_negative_price, now with that reason), as are prices per character or by a formula.
* Orders: the fee is booked on its item, the way your add-on plugin books a flat fee: in the item's total, with a line on the item naming it ("Gift wrap: Red paper: +€3.00, once for the whole line"). It is never a product line of its own, so stock and the order total (what the buyer paid) stay right.
* Refunds: a WooCommerce refund of whole units of an item at exactly the price paid is sent to sudemi by line, so sudemi keeps the once-per-line fee until the last unit goes back (then the fee is refunded with it). Any other amount is sent as the amount you entered, as before.
* An order accepted from the sudemi Orders page now also writes what the buyer typed or chose on the order line.

= 1.4.9 =
* Orders: when sudemi holds an order's payout, the order list shows why instead of the payout date (an open card dispute, an open cancellation request or an open return request), and the order page shows it in its own row "Payout on hold". The payout follows once it is resolved.

= 1.4.8 =
* After an update of the plugin, your shipping rules are sent to sudemi within a minute. Until now a shop that updated to 1.4.7 sent them only with its next catalogue sync or shipping change.

= 1.4.7 =
* Shipping: your WooCommerce shipping rules are sent to sudemi, so a parcel of several items costs what your own checkout would charge: a flat rate cost with [qty] (for example 4.95 + 1.50 * [qty]) charges every extra item, shipping class costs count per order or per class as you set them, and free shipping over a minimum amount makes the parcel free on sudemi from that amount (shown with VAT; a minimum your cart shows without VAT is raised by your VAT rate, so it never ships free earlier than in your shop). The rules are sent after every catalogue sync and a minute after you change a shipping zone, method, shipping class or tax setting.
* One shipping method per country is used for every product and for the parcel: the cheapest one for an item without a shipping class. A flat rate cost with [qty] or a fee with a maximum is now read too, so those countries are offered where they were left out before.
* What cannot be copied exactly (a percentage fee, class costs charged per class, a table-rate or live carrier plugin as the only method) is charged at your highest rate, or not offered when no rate can be worked out, and is reported to sudemi and shown on the Shipping tab, so you can set a price for those countries on sudemi.
* The new texts in all twelve languages.

= 1.4.6 =
* Product photos: also sends variation galleries from popular add-ons. A variation with its own photos sends only those, its own main photo first, the way your storefront shows them: from WooCommerce's own variation gallery (WooCommerce 11.1 and later), WooCommerce Additional Variation Images, Variation Images Gallery for WooCommerce (Emran Ahmed and RadiusTheme), WooThumbs and Smart Variations Images. A variation without its own gallery keeps the product's photos, as before.
* Photos on a CDN or another website are accepted by sudemi now, not only photos on your own domain. A photo address starting with http:// is sent as https:// when your shop itself uses https.
* At most 50 photos are sent per product or variation; when there are more, the "Products on sudemi" page says so.
* The new text in all twelve languages.

= 1.4.5 =
* "Confirm orders automatically when the items are in stock" is now off unless you turn it on (sudemi > Orders). A shop that never saved this setting now answers each new order by hand, so nothing is accepted before you have checked it; a shop that turned it on keeps it on.
* Every admin page shows the orders from sudemi that are waiting for your answer, each with what was ordered, the total and the date to answer by, and the sudemi menu shows how many are waiting. An order not answered by then is released: the buyer is charged nothing and the order is cancelled. sudemi also e-mails you about each new order.
* The new texts in all twelve languages.

= 1.4.4 =
* The sizes and colours of a variable product are sent as one group, so AI assistants show the product once with its sizes and colours to choose from, instead of one result per size.
* Each variation also sends its attributes by name (for example Size: M, Colour: Red), so an AI assistant can pick exactly the variation the buyer asked for, with its own price.
* Fix: a variation with an "Any" attribute (for example "Any colour") is now listed once per colour the buyer can pick, and the order in your shop names the colour that was bought. Before, it was one listing without a colour, and the order line said no colour at all. A combination you also set up as its own variation keeps that variation's price, as in your shop.
* A text the buyer types (for example a name printed on a shirt) is now asked on sudemi too, with its price. It is read from WooCommerce Product Add-Ons (product add-ons and global add-on groups), Advanced Product Fields for WooCommerce and PPOM when the shop uses one of them (text fields), and the typed text is written on the order line under the field's name. For shops without an add-on plugin there is a new setting on the product's sudemi tab ("Text the buyer types", longest text, required) and a "Buyer types a text" box on each variation, for example on the "Custom name: Yes" variations that carry the extra price. An order without a required text is declined, so nothing is made without it.
* Choices the buyer makes from your add-on plugin's list (a select, radio buttons or checkboxes, for example gift wrap +3.00) are asked on sudemi too, each with its price, from WooCommerce Product Add-Ons, Advanced Product Fields, PPOM, YITH WooCommerce Product Add-ons and ThemeHigh Extra Product Options. Texts and choices are written on your order line the way that plugin writes them itself, so you see them as on any other order.
* Everything else your product says is sent too: a sale price with its start and end date (WooCommerce's own schedule), the stock status and whether backorders are allowed, length, width and height, "sold individually", the minimum, maximum and step quantities set by a min/max quantity plugin, and quantity prices from Tiered Pricing Table. A price update never ends a running sale.
* An add-on that lowers the price (a discount), is priced per character, or is charged once per order line (a flat fee: Product Add-Ons "flat fee", Advanced Product Fields "fixed", PPOM "fixed fee", YITH "sell individually") is not offered on sudemi yet, never free and never at the wrong price; a product that requires one is not listed. What is left out is recorded on the product (meta _sudemi_not_offered) and in the log.
* Orders from sudemi keep your quantity rules (minimum, step, maximum, sold individually), and a product you sell on backorder is accepted without stock.
* A product that needs more than five texts or choices from the buyer is not listed (required ones come first); before, a required sixth was left out.
* New per-product setting on the sudemi tab: "Accept returns of personalised items" (off by default). An item made with a text the buyer typed is not returnable by default, as EU law allows, and buyers are told before paying; tick it to accept returns of such items on that product.
* What the plugin leaves out or cannot read (an add-on it cannot charge yet, a product needing more than five texts, a product without a price, more combinations than sudemi lists, an add-on plugin it cannot read such as ThemeComplete) is now reported to sudemi with each catalogue push, and shown on the "Products on sudemi" page with what sudemi refused, in plain words.
* A page of the full catalogue sync is sent in requests of at most 500 listings, so a product with many variations (100 or more, or an "Any" attribute with many values) never makes a request sudemi refuses.
* Prices of ThemeHigh Extra Product Options (paid version, per field and per option, fixed or a percentage) are read; a price type sudemi cannot charge leaves that option out, never free.
* Any other add-on or product options plugin that is active is reported on the "Products on sudemi" page (sudemi cannot read its options); when its data on a product shows a required option, that product is not listed.
* A product or variation without a price is not sent to sudemi (never sold free) and is reported as not listed.
* What a saved product leaves out no longer costs a request of its own while you save: it goes with the next push or the next heartbeat, in one request, and is retried when sudemi cannot be reached.

= 1.4.3 =
* WordPress.org listing: a full description in plain words, every call the plugin makes to sudemi listed under External services, more questions answered, and screenshots.
* Nothing changes in how the plugin works with sudemi, your orders, the statistics or the payment bar.

= 1.4.2 =
* Ready for the WordPress.org plugin directory: the plugin passes WordPress.org's Plugin Check.
* The text domain is now sudemi-connector, the plugin's slug. The translations in all twelve languages are the same and still come with the plugin; a language pack from WordPress.org, when there is one, is used first.
* Tested up to WordPress 7.1.
* Nothing changes in how the plugin works with sudemi, your orders, the statistics or the checkout banner.

= 1.4.1 =
* Every sudemi page says how buyers pay your shop. Red while Stripe is not connected: your products are listed on sudemi and buyers pay on your own website, with a Connect Stripe button (and a line when Stripe needs more information). Green when Connect Stripe is done and buyers pay through sudemi. Red with a link to support when your shop is paused over a payment provider restriction.
* The answer is kept for one minute, so moving between pages adds at most one call a minute. With an older sudemi, or when sudemi cannot be reached, no banner is shown and the page works as before.
* The new texts in all twelve languages.

= 1.4.0 =
* A sudemi menu of its own, with a redesigned admin: Dashboard, Products on sudemi, Orders, Shipping, Payouts, Shop profile, Support and Settings, with the connection state always in view.
* Dashboard: sales, orders, what you receive, average order, how often your products were shown in AI assistants' searches, opened and put in a cart, and conversion, for 7, 30 or 90 days; daily charts, top products, orders by status and where buyers are.
* Products on sudemi: every product as sudemi has it, whether buyers see it and why not (in plain words), its numbers for 30 days, and a switch to show or hide it on sudemi without changing your shop.
* Shop profile: the description, e-mail for buyers' questions and return period buyers see, edited here; a catalogue sync no longer overwrites them with the WordPress tagline. The shop name is changed through a support request.
* The header says when the shop has stopped reporting in, instead of an old "live" answer.
* Every new text in all twelve languages; a test now checks that every text of the plugin is translated in all of them.

= 1.3.4 =
* Every translation reviewed against the English (11 languages): money words, one form of address per language, plain wording.
* "When you are paid" now says it exactly: 14 days after delivery, or 28 days after shipping when delivery is never reported.

= 1.3.3 =
* When building the WooCommerce order for a sudemi order fails with an error, the claim on that order is given up at once, so the next heartbeat tries again (before, it waited ten minutes).

= 1.3.2 =
* A sudemi order can no longer become two WooCommerce orders. Before, two accepts at the same moment (a double click on Accept, a bulk accept, or an accept by hand while automatic confirmation was answering) could each build the order and take the stock twice. Now the sudemi order is claimed in the database before the WooCommerce order is built, and only the one that claims it builds it.

= 1.3.1 =
* When the answer to a confirmation is lost and the order turns out to be declined or cancelled on sudemi, the order note now says at once who ended it (the buyer, your shop or sudemi), as it already did when the change arrived later.

= 1.3.0 =
* Manage sudemi orders inside WooCommerce: WooCommerce > sudemi > Orders shows the sudemi portal's order table (status, date, search and sort filters, paging), a CSV download of the filtered orders (in any of the 12 languages, decimal point or comma), and bulk actions: accept, decline with a reason, mark shipped with a carrier and a tracking code per order, mark delivered.
* Each order has its own page, as on the portal: items, money (with commission, what you receive and what was refunded), tracking, the history, the payout (state, expected, paid out, due date), an open return request with accept and decline, and the actions sudemi allows right now: accept, decline, ship with carrier and tracking, delivered, partial or full refund, cancel. Each links to its WooCommerce order.
* sudemi stays the source of truth: every action goes to sudemi, and only sudemi's answer changes the WooCommerce order.
* Automatic confirmation can be switched off on the Orders page; waiting orders are then accepted or declined there by hand (before, they were only logged). An accepted order is booked in WooCommerce first, as with automatic confirmation.
* Changes made on the sudemi portal (or by sudemi support, or by a deadline) reach the WooCommerce orders through the heartbeat's change feed: shipped with tracking, delivered, refunds (recorded as WooCommerce refunds, never sent back), cancellations (stock restored), and orders accepted on the portal (booked in WooCommerce). A change is applied only when it is newer than what the order holds; a daily check of the last day's orders is the safety net.
* Shipping tab: the prices buyers pay per country, as on the portal; keep your WooCommerce zone prices, or set your own countries and prices on sudemi (prefilled from your zones).
* Payouts tab: your payout account state and this shop's payouts per currency (paid out, scheduled, waiting for shipment, on its way, held).
* "Mark delivered on sudemi" in the WooCommerce order actions, so no delivery-status plugin is needed.
* Tracking after shipping: tracking added or corrected on an order that was already reported shipped (the order is Completed) is sent to sudemi, which e-mails the buyer the new code. It works with the tracking fields read before and with WooCommerce Shipment Tracking / Advanced Shipment Tracking. Only a change made in the shop is sent, never sudemi's own tracking back; without an answer it is sent again on the next heartbeat. An order sudemi still has as paid is marked shipped with the new tracking instead.
* The order page has "Change tracking" for a shipped order (prefilled with the current tracking), and "Mark shipped" with a tracking code also works for an order shipped elsewhere a moment ago (bulk too).
* A cancelled order's note says who cancelled it: the buyer, your shop, or sudemi (before, every cancellation read "Cancelled by the buyer").
* A declined order's note says who declined it too: your shop (portal, seller API, this plugin), sudemi on its own (for example because the order was not answered in time), or the buyer before the order was confirmed. The buyer was never charged; the stock is restored.
* The change feed never stalls on one order: an order whose change cannot be applied (sudemi busy, or the order could not be booked) is read from sudemi again on later heartbeats, and given up on after 3 days with an error in the log, while the rest of the feed goes on. A refund made on sudemi is recorded once, also when the heartbeat and the sudemi page apply it at the same moment. Orders shipped before 1.3.0 do not send their tracking to sudemi again after the update.
* All new screens in the 12 languages. PROTOCOL.md: current copy (section 4d).

= 1.2.13 =
* VAT on shipping follows the shop's own shipping tax class setting: with WooCommerce's default "based on cart items", an order with only reduced-rate goods books (and syncs) the reduced rate on shipping, and a cart with no taxable goods gets untaxed shipping, as in WooCommerce's own checkout.

= 1.2.12 =
* Currencies: a sudemi order is booked in the currency the buyer paid in. An order in another currency than the shop's is declined straight away (the buyer is not charged) and the reason is logged.
* Money is converted with each currency's own minor units (no fixed x100), for prices, shipping, orders and refunds.
* Refunds sent to sudemi say their currency; a refund in another currency than the buyer paid in is not sent, and the order says why.
* The settings page shows the shop currency and the currency sudemi has for the shop, with a warning when sudemi does not support it. Order history shows the currency each order was paid in.

= 1.2.8 =
* A sudemi order is booked in WooCommerce at what the buyer paid. Each line gets the price the buyer paid on sudemi (not the shop's current price, which may have changed since the last sync), the shipping the buyer paid is added as a shipping line ("sudemi shipping"), and the payment method is sudemi. The order total now equals the amount the buyer paid. Before, the order had the goods at the catalogue price, no shipping and no payment method, so the shop's books missed the shipping.
* The VAT is taken out of the paid amounts using the shop's tax rates for the destination country, rather than added on top, so the total never moves away from what was paid. Shops without taxes enabled get the amounts as they are.
* With a sudemi core that does not send the paid amounts yet, orders are built from the catalogue as before.
* PROTOCOL.md: current copy (shipping_minor and unit_price_minor on pending orders).

= 1.2.7 =
* No full catalogue sync runs inside a page request. The full sync was already a WP-Cron event (never run by an admin or storefront page itself), but with ALTERNATE_WP_CRON WordPress runs due events inside the visitor's own page request, where a whole sync kept that request busy for minutes. The sync now remembers where it stopped: inside a page request it sends at most 25 products (about two seconds) and schedules the rest as a follow-up event; from wp-cron.php (a real cron entry or WordPress's own background request) it runs to the end. A database lock keeps two requests from sending it at once; a sync stopped halfway resumes where it stopped.
* Editing a variable product or one of its variations sends every variation's whole listing in one push, with the shop's catalogue revision computed after the save, so such an edit no longer costs a full catalogue sync. The revision is only sent when no price change is queued, the category tree sudemi holds is current, every request of the push was accepted whole, and no listing removed in the shop is still waiting for a full sync to take it off sudemi.
* A product or variation that stops being sellable (unpublished, disabled, hidden, trashed, deleted) is counted as a removal: until a full sync has taken it off sudemi, no push carries the catalogue revision. Before, editing another product after such a change could make sudemi agree with the shop while the removed product stayed listed.
* Product changes are pushed once at the end of the request (after WooCommerce's own parent sync), instead of once per save hook.
* PROTOCOL.md: current copy (a full sync never runs inside a page request).

= 1.2.6 =
* The full sync's commit carries the catalogue revision the shop had when the sync started. sudemi adopts it, so a product changed or removed while the sync ran is caught by the next heartbeat and synced. The heartbeat right after the commit is still sent.
* Saving a simple product (and a stock change) sends the product's whole listing (title, description, price, stock, categories, images, shipping) instead of price and stock only, with the shop's catalogue revision computed after the save when nothing else is waiting to be sent. sudemi adopts it when every item applied, so a product edit no longer costs a full catalogue sync. Variable products and their variations, a product that is not published and visible, and a push while queued price changes wait still go without the revision (a full sync follows, as before). When the category tree changed since it was last sent, it is sent first; if that fails, the push goes without the revision.
* A newer push for a product drops its older queued price, which could otherwise be sent after it and put the old price back.

= 1.2.5 =
* Order safety: a paid order is never cancelled because sudemi could not be reached. Only a definitive answer changes the WooCommerce order: "already answered, PAID" (an earlier confirmation landed and its reply was lost) keeps the order and moves it to Processing; DECLINED cancels it and restores the stock. No answer, a server error, "slow down" (429) or a refused site (409) leaves the order on hold with its stock reserved, and it is asked about again on the next heartbeat. Before, any of these cancelled the order and restocked it although the buyer could already have been charged.
* Orders still on hold are checked with sudemi on every heartbeat until sudemi says how they ended, so an order whose reply was lost, or whose window closed, no longer stays on hold forever.
* A sudemi order whose WooCommerce order was cancelled is refused on sudemi (the buyer is released), never accepted again.
* Cancelling an order that is accepted but still waiting for the other shops in the buyer's payment now releases the buyer on sudemi; before, sudemi was not told and could take the money later. If sudemi took the money in the meantime, the order is cancelled there with a full refund.
* Shipped and delivered reports (and those cancellations) that do not get through are queued and sent again on every heartbeat until sudemi answers; before, a failure was logged as a success and lost.
* Price changes queued while sudemi was unreachable: a newer price saved while an older one was being sent is no longer dropped, and a batch sudemi refuses for good is not resent forever (a full sync carries it).
* A catalogue sync that sudemi holds back (it would remove many products) is reported as on hold, not as synced.
* After a full catalogue sync the plugin tells sudemi at once which catalogue state the sync described. Before, sudemi adopted whatever the next heartbeat reported, so a product removed in the minutes after a sync could stay listed on sudemi.
* The sudemi screen shows when the last report succeeded, how many order updates are waiting, and how to set up a real cron job (WP-Cron only runs on visits; call wp-cron.php every 5 minutes and set DISABLE_WP_CRON). In all 12 languages.

= 1.2.4 =
* Return requests: after delivery a sudemi buyer may ask to return an order, and the shop answers within 7 days. Open requests now appear on the WooCommerce order screen and under WooCommerce → sudemi (Return requests), with the buyer's reason and the answer-by date. Accept, or reject with a reason (required; the buyer is shown it). Without an answer, sudemi decides. After accepting, refund the buyer once the item is back with a normal WooCommerce refund on the order; it goes through sudemi and closes the request. Each new request is also noted on its order. In all 12 languages.
* A buyer who cancels a paid order on sudemi before it ships (free of charge, refunded at once) now cancels the WooCommerce order too, with a note and the stock restored, so it is not shipped by mistake. The plugin does not send a second cancellation or refund for it.

= 1.2.3 =
* Every signed call now says which site it comes from (the Sudemi-Site header, this WordPress site's own address). A staging copy or a restored backup of the shop holds the same connection, and sudemi now refuses its calls, so a copy can no longer push its catalogue or answer orders as the live shop.
* When sudemi refuses this site because the shop is connected under another address, the sudemi screen says so: if this site is a staging copy or a restored backup, disconnect sudemi there; if the shop moved, connect it again. In all 12 languages.

= 1.2.2 =
* New Support tab on WooCommerce → sudemi (once the shop is connected): open a ticket with sudemi support (category, subject, message, optionally a sudemi order ID), see this shop's tickets with their status, read the conversation and reply. Replying to a closed ticket opens it again. Calls are signed with the shop's key like every other call; the plugin sends no e-mail itself (sudemi e-mails the shop's contact address when support answers, in the admin's language). In all 12 languages.

= 1.2.1 =
* New per-product setting (Product data → sudemi tab): "Right of withdrawal". For products that legally fall under an exception of the EU right of withdrawal (Directive 2011/83/EU, art. 16): sealed for hygiene reasons, made to the buyer's specifications or personalised, perishable, sealed audio/video/software, newspapers and magazines, inseparably mixed after delivery, or alcohol with a market-dependent price delivered after 30+ days. sudemi shows the exception to the buyer before payment. Default: none (the normal right of withdrawal applies). Variations follow their parent product. A change re-sends the catalogue within a minute.

= 1.2.0 =
* Shipping prices are now sent to sudemi, read from your WooCommerce shipping zones (flat rate with a fixed cost, plus the product's shipping-class cost; unconditional free shipping). Without them sudemi buyers could not find or order your products. Countries without a fixed price are left out, not guessed.
* Delivery times: two new settings on the sudemi screen (days until dispatch, days in transit), sent with every product.
* The product barcode (WooCommerce's GTIN/EAN/UPC/ISBN field) and brand are sent, so your offer can appear next to other shops selling the same item.
* Changing a shipping zone or method re-sends the catalogue.
* Fixed: stock was reduced twice for an order received through sudemi.
* Refunds made in WooCommerce (full or partial) and cancelling a paid order are passed to sudemi, which holds the buyer's payment and pays it back; the outcome is noted on the order.
* Fixed: shops that enter prices without tax sold on sudemi without the VAT. Prices are sent as buyers pay them (with VAT), and taxable shipping costs include the destination's shipping tax.
* Variable products: each variation (size, colour...) is sent as its own listing with its own price, stock, SKU and barcode, and an order adds exactly that variation. The variable parent, grouped and external products are no longer sent (they cannot be bought as one item).

= 1.1.0 =
* One payment per cart: when the buyer paid several shops at once, an accepted order stays On hold (not paid, no address) until every shop has answered. It then moves to Processing, or is cancelled with the stock restored if the payment was released.
* Fixed: a failed order answer no longer stops the heartbeat (missing error log level).

= 1.0.0 =
* First release.
