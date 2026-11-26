=== Yapi.net - Real Estate Portfolio ===
Tags: real estate, property listings, property portfolio, real estate agents, emlak
Requires at least: 6.3
Requires PHP: 8.1
Stable tag: 1.0.0

Connect your real estate office's public Yapi.net portfolio with your own WordPress website.

== Description ==

Yapi.net is a digital real estate platform for property buyers, sellers, tenants and real estate professionals. The plugin connects a corporate real estate office's public portfolio to its WordPress website. Published property listings and purchase or rental requests are imported as regular WordPress posts with original listing numbers, photos, descriptions, property specifications and visible source links to Yapi.net.

* Synchronize public listings for one selected real estate office.
* Create ordinary WordPress posts in dedicated Yapi.net categories.
* Update the same post when price, description, photographs or specifications change.
* Confirm removed listings against the original service before moving an imported post to draft. No imported content is deleted.
* Preserve exact listing identifiers and include a visible link to the original Yapi.net listing.
* Optional featured photo download and source canonical URL.
* 15 languages for the plugin controls and generated listing labels, including right-to-left layouts.
* Show a portfolio using [yapinet_listings] on any WordPress page.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New > Upload Plugin, then activate it.
2. Open Settings > Yapi.net.
3. Enter your public Yapi.net corporate profile URL or office slug. For example, https://yapi.net/tr/emlak-ofisleri/your-office .
4. Select the listing language, choose automatic hourly synchronization and the preferred publication options, and save.
5. Select Synchronize now. Larger portfolios continue in short scheduled batches.
6. Your imported listings appear under Posts > Categories > Yapi.net. To show a dedicated portfolio, add [yapinet_listings] to a page.

== Frequently Asked Questions ==

= Does the plugin obtain private office data? =

No. It reads only the selected office's publicly published listings through Yapi.net's public read API. No API password, private customer records, or account credentials are needed. Selecting a public office slug does not prove legal ownership of that office; use your own authorized public portfolio.

= Will it publish duplicate posts? =

No. The original listing number is stored as an exact string and used to identify the same WordPress post on subsequent syncs.

= What happens when a property is archived at Yapi.net? =

The plugin confirms its absence through the listing-detail endpoint before withdrawing the corresponding published WordPress post to draft. Other website posts and media are not deleted. A transient service error does not withdraw listings.

= Does my site link to Yapi.net? =

Every imported post contains a visible Yapi.net source link to the original property listing. Source canonical URLs are optional: enabling this setting tells search engines the original Yapi.net page is the canonical source, which can affect indexing of the copied page. The source link is included in either mode.

= Does synchronization work without visits to my website? =

WordPress WP-Cron runs scheduled jobs when the site receives visits. On low-traffic sites, configure the hosting provider's standard WordPress cron trigger so synchronization runs reliably. You can always start a synchronization manually from the plugin settings.

== External service ==

This plugin uses the official Yapi.net public real estate API at https://yapi.net. The selected office slug, page number and language are sent in read-only HTTP requests. The returned public listing content, property metadata, categories and images are used to create posts. Public gallery images may be loaded by visitors from their original HTTPS media URLs. If featured images are enabled, eligible Yapi.net images are downloaded to the WordPress media library. No private WordPress user credentials are sent to Yapi.net.

Official website: https://yapi.net
Product overview: https://yapi.net/tr/landing
API documentation: https://yapi.net/scalar

== Changelog ==

= 1.0.0 =
* Initial public corporate portfolio synchronization.
* Standard WordPress posts, categories, visible source links, structured listing details and gallery.
* Hourly synchronization, safe paginated updates and non-destructive archive reconciliation.
* 15-language support.
