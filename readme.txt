=== Brimly – Class Booking for Studios ===
Contributors: brimly
Tags: booking, class schedule, yoga, pilates, appointments
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Brimly class schedule on your site: members book, buy their passes and pay without leaving your pages.

== Description ==

[Brimly](https://brimly.fr) is booking software for group class studios: yoga, pilates, reformer, barre, dance, boxing, cross-training. This plugin shows your Brimly widgets on your WordPress site, in your colours, with a block or a shortcode.

**What your members can do, without leaving your site**

* See the week's classes and the places left, and book in two clicks.
* Join the waiting list when a class is full.
* Book a free trial class without creating an account.
* Open their member area: bookings, passes, shop, invoices, loyalty.
* Buy a pass or a membership and pay online (Stripe), right in the widget.
* Book an appointment (massage, treatment) from your available slots.

**Four widgets**

* **Class schedule**: the week in columns from 640 px wide, day tabs on phones.
* **Appointments**: your free slots, service by service.
* **Member area**: the full member area, the same as in the Brimly app.
* **Contact form**: enquiries go straight to your Brimly CRM.

**How it works**

Add the **Brimly** block to a page, or the `[brimly]` shortcode anywhere else (classic editor, page builders, text widgets). The widget sizes itself to its content. Your campaign tracking (UTM, Google Ads, Meta) is passed on until sign-up.

You need a Brimly studio. No account yet? [Try Brimly free for a month](https://brimly.fr/essai).

== External services ==

This plugin connects to **Brimly** (brimly.fr), the booking service of your studio, to show your widgets. It is required: the schedule, bookings, member accounts and payments are provided by Brimly.

* **What is loaded, and when:** on the pages where you added a Brimly block or `[brimly]` shortcode only, the visitor's browser loads the script `https://brimly.fr/embed.js`, which displays your widget in a frame served by brimly.fr. Nothing is loaded on other pages, and nothing is loaded in the WordPress admin, except when you click "Preview the widget" in the block settings.
* **What is sent:** like any embedded content, the visitor's browser sends brimly.fr its IP address, browser details and the address of the page showing the widget; campaign parameters in that page's address (utm_*, gclid, fbclid, ref) are passed on to attribute bookings. When members book or sign in, the details they enter (name, email, phone, payment) are sent to Brimly, which processes them on behalf of your studio. The plugin itself stores only your studio identifier and the credit link choice, in your WordPress database.
* Brimly terms of service: https://brimly.fr/cgv
* Brimly privacy policy: https://brimly.fr/confidentialite

Online payments in the widget are processed by Stripe, on behalf of your studio, under your studio's Stripe account.

== Installation ==

1. Install and activate the plugin.
2. Go to **Settings → Brimly** and enter your studio address: your studio identifier, or the address of your Brimly booking page (for example `https://brimly.fr/s/studio-lumen`).
3. Add the **Brimly** block to a page, or the `[brimly]` shortcode, and publish.

**Member area inside the widget:** in Brimly, open Settings → Public page → Member area in the widget, and enter your website address. Until then, the member area opens in a new tab.

== Frequently Asked Questions ==

= Do I need a Brimly account? =

Yes. The plugin shows the widgets of your Brimly studio. You can [try Brimly free for a month](https://brimly.fr/essai).

= Which shortcode options are there? =

`[brimly]` shows the class schedule of the studio set in Settings → Brimly. Options: `type="planning"` (class schedule), `type="rdv"` (appointments), `type="espace"` (member area), `type="contact"` (contact form), and `studio="your-studio"` to show another studio.

= The widget does not show =

Check the studio address in Settings → Brimly, then look at the published page (the editor shows a placeholder). If a caching or optimisation plugin delays JavaScript (for example "Delay JavaScript execution"), exclude `brimly.fr/embed.js` from it.

= Can members pay without leaving my site? =

Yes, from the member area in the widget, once your website address is set in Brimly (Settings → Public page → Member area in the widget). Card payments are shown in the widget; Apple Pay and Google Pay may not appear, depending on the browser.

= Does the plugin add links to my site? =

Only if you choose to: the "Bookings with Brimly" credit link is off by default (Settings → Brimly). The widget frame itself, served by Brimly, shows a discreet "Powered by Brimly" line.

== Screenshots ==

1. The class schedule on a studio's website: the week in columns, places left and a Book button on each class.
2. The member area opened in the widget, on a phone.
3. The Brimly block in the editor, with its settings.
4. Settings → Brimly.

== Changelog ==

= 1.0.0 =
* First release: Brimly block and [brimly] shortcode (class schedule, appointments, member area, contact form), Settings → Brimly, optional credit link.
