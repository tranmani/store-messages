=== Store Messages ===
Contributors: storemessages
Tags: woocommerce, email, tracking, newsletter, email templates
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.4.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Beautiful, customisable emails from your WooCommerce store to your customers, sent from the order screen. Templates and layout are plain HTML you control.

== Description ==

WooCommerce's "Note to customer" email is the usual way to send a tracking link, and it looks dated. Store Messages gives every message to your customers a clean, modern layout, and adds a "Send a message" box to the order screen.

* **Send from the order** — pick a message, paste the tracking link (or type the number and pick the carrier), add a personal note, preview, send.
* **Built-in occasions** — order shipped (tracking), ready for pickup, item unavailable, refund issued, order delayed, payment reminder, review request and a blank personal message. Add as many of your own as you like.
* **Plain HTML** — every template and the layout around them are HTML in a code editor with a live preview (desktop and mobile), sample or real order data, and test sends.
* **Placeholders** — `{first_name}`, `{order_number}`, `{tracking_url}`, `{order_items}`, `{refund_amount}` and more, plus `{if tracking_url}…{else}…{/if}` blocks.
* **Better customer notes** — "Note to customer" is sent with your layout; a tracking link pasted into a note becomes a "Track your package" button.
* **One email instead of two** — mark the order Completed while sending, without WooCommerce's "Order complete" email on top.
* **Tracking for customers** — shown on the order in My account and in WooCommerce's own emails.
* **A record of everything** — each send becomes a private order note, appears in the order's history and on the Activity tab.
* **Carriers** — Swiss Post, La Poste/Colissimo, DHL, DPD, GLS, UPS, FedEx, PostNL, Poste Italiane, Correos, InPost, Royal Mail, USPS and a universal tracker; edit or add your own.
* **Newsletters** — a subscriber list (checkout checkbox, My account, a sign-up popup and a shortcode), campaigns in the same layout with product cards, sent in batches your mail server accepts, and one-click unsubscribe.
* **Welcome code** — new subscribers get a welcome email with their own single-use code (for example 10% off the first order).
* **Moving from MailPoet** — import its subscribers; their old unsubscribe links keep working.
* **Delivery** — sends through `wp_mail()`, so your SMTP or email-delivery plugin applies. Plain-text alternative included.
* Updates from GitHub through WordPress's normal "Update now".

No accounts, no tracking pixels, no upsells.

== Installation ==

1. Download `store-messages.zip` from the latest GitHub release and upload it on Plugins → Add New → Upload.
2. Activate. Go to WooCommerce → Messages to adjust the layout and templates.
3. Open any order and use the "Send a message" box.

== Frequently Asked Questions ==

= Do my emails still go through my SMTP plugin? =

Yes. Messages are sent with `wp_mail()`.

= Can a shop manager edit the HTML? =

Yes. Administrators keep their HTML exactly as written; other users are limited to the HTML WordPress allows in posts plus email layout tags.

= How do I change where updates come from? =

Use the `stms_update_repository` filter, or turn update checks off on the Settings tab.

== Changelog ==


= 1.4.2 =
* Template text (body included) is translated before placeholders are filled, so translations work for every recipient's name, code and date.
* Dates in emails use the recipient language's date format.
= 1.4.1 =
* The My account checkbox now also appears on the registration form (WooCommerce's own and theme login/register popups that use WooCommerce's register hooks). Unticked by default; ticking it subscribes the new customer, who then gets the welcome email and code. Accounts created at checkout still use the checkout checkbox.

= 1.4.0 =
* Automatic emails: WooCommerce's and WordPress's own emails can use your own text, each as a template on the Templates tab, switched on per email on the Settings tab. Covers order received, on hold, complete (with the tracking link), refunded (full and partial, with the amount and reason of that refund), payment failed, cancelled, order details / invoice, password reset, new account, email confirmation, password and email address changed, privacy requests, and the new order / cancelled / failed emails to the store.
* They go out in the language the customer ordered in (account emails: the language of the page the customer is on, else of their latest order) and keep WooCommerce's order table, payment instructions, addresses and attachments. Store emails stay in the store's language.
* Copies of the automatic emails to customers appear in the order's message history with a Preview, like messages sent from the order screen.
* New placeholders: {order_details}, {customer_details}, {refund_total}, {partial_refund}, {needs_payment}, and account values ({user_login}, {reset_url}, {set_password_url}, {login_url}, {new_email}, {request_type}, {download_url}, {expires_date}, {privacy_policy_url}).
* An email whose template fails to build is sent with WooCommerce's own text instead.

= 1.3.0 =
* Every message in an order's "Sent from here" history has a Preview button that opens the email in the preview window. New sends keep a copy of the exact email (compressed, the last 20 per order); messages sent before 1.3.0 are rebuilt from their template with the tracking link that was sent, and the preview says so.

= 1.2.2 =
* Order messages go out in the language the customer ordered in: tracking, "Note to customer", refund, delay and every other order template, with dates, statuses and links in that language too. Previews and test sends on an order show that language. Works with Overlay Multilingual and WPML order data; other plugins can use the `stms_order_language` filter.
* Built-in customer texts translated into French, German, Italian, Spanish, Dutch and Polish. Regional locales (de_CH, fr_BE…) use their language's translation. Templates you edited are translated through your Overlay Multilingual dictionary, as newsletters already were.

= 1.2.1 =
* Brave Popup forms can add subscribers: tick the popups on the Sign-up tab and each sign-up joins the list and gets the welcome email with its personal code. The tab warns when a ticked popup still sends to another newsletter service inside Brave.

= 1.2.0 =
* Newsletters: a subscriber list with Campaigns, Subscribers and Sign-up tabs. Write a campaign in the same layout as your other emails, preview it, send yourself a test, then send it now or schedule it. It goes out in batches (25 every 5 minutes by default) and skips anyone who unsubscribed in the meantime.
* `{bestsellers}` and `{products:12,34}` add product cards to any email.
* Ways to subscribe: a checkbox at checkout and in My account, a sign-up popup (bottom sheet on phones, waits for the cookie banner) and the `[store_messages_signup]` shortcode. Optional double opt-in.
* Welcome email with a personal, single-use code: amount, validity, first order only and "not with other codes" are set on the Sign-up tab.
* Every marketing email has an unsubscribe link and List-Unsubscribe (one-click) headers. The unsubscribe page asks before acting, so link scanners cannot unsubscribe people.
* Import from MailPoet: status carries over and old MailPoet unsubscribe links keep working after MailPoet is removed.
* Export subscribers as CSV; subscribers are included in WordPress's personal data export and erasure.
* Deleting the plugin keeps the subscriber list unless `STMS_REMOVE_ALL_DATA` is defined.

= 1.1.0 =
* WooCommerce's own emails (order received, processing, completed, refunded, new account, password reset, the emails to you…) now use the Store Messages layout: same logo, card, colours and footer. Their wording stays WooCommerce's. Product images are shown in the order table.
* WordPress's plain-text emails (password reset, new user, email change…) are sent as HTML in the layout, with the original text as the plain-text part.
* Both can be switched off on the Settings tab ("All other emails").
* Takes over from MailPoet's "use the MailPoet editor for WooCommerce emails" when both are active.
* An empty preview line no longer hides the start of the message in the inbox list.

= 1.0.0 =
* First release.
