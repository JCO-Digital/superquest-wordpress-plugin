=== SuperQuest ===
Contributors: jcodigital
Tags: game, product-finder, quiz, wheel-of-fortune, personality-test
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed SuperQuest content with a block, a shortcode or an Elementor widget, or show them site-wide as a popup.

== Description ==
SuperQuest is a platform for creating, publishing and managing interactive experiences such as product choosers, calculators, surveys, quizzes and various game formats. Turn passive visitors into active participants and help them engage and take action.

This plugin connects a WordPress site to your SuperQuest organisation so its quests can be placed anywhere in your content.

A SuperQuest account is required. Quests are created and edited in the SuperQuest dashboard, not in WordPress. You can get started for free at: https://app.superquest.ai/register

= Features =

* **SuperQuest block** – pick any quest of your organisation from a searchable list and place it in a post, page, template or pattern.
* **Elementor widget** – the same quest picker in Elementor's panel, for sites built with it.
* **Shortcode** – `[superquest id="your-quest-id"]` places a quest anywhere else: the classic editor, a widget, another page builder or a theme template.
* **Popup quests** – show one or more quests above the footer on every page, with a list of pages to leave out.
* **Fast loading** – the SuperQuest loader is only added to pages that need it, and loads asynchronously, so the rest of the page never waits for it.
* **Usage overview** – see every page, post, template and synced pattern that holds a quest.
* **Multilingual** – the language of popup quests follows Polylang automatically; other plugins can hook the `superquest_locale` filter.

= External services =

This plugin connects to SuperQuest, a service operated by J&Co Digital Oy under the domain superquest.ai. The plugin does not work without it.

**Quest list (api.jquest.fi)**
When an administrator saves the Organisation ID or refreshes the quest list, and when an editor presses "Refresh quests" in the block, the plugin sends the Organisation ID to `https://api.jquest.fi` and stores the returned list of quest titles and IDs on your site. No visitor data is involved.

**Quest player (files.jquest.fi)**
On pages that hold a quest — as a block, a shortcode or an Elementor widget — an active popup quest, or when "Always load" is enabled, the visitor's browser loads the SuperQuest loader script and the quest application from `https://files.jquest.fi`. As with any resource served by a third party, the visitor's IP address, browser information and the page address are sent to that server. Which quest the visitor sees, and their answers, are processed by SuperQuest.

The loader is loaded after cookie consent by default when a consent manager blocks it. Site owners can opt in to marking it as essential for Cookiebot, OneTrust and CookieYes on the Popup screen.

**Dashboard link (https://app.superquest.ai/)**
The block offers editors a link to open the selected quest in the SuperQuest dashboard. Following the link is up to the editor; nothing is sent automatically.

Terms of use: https://superquest.ai/terms-of-use/
Privacy policy: https://superquest.ai/privacy-policy/

= Source code =

The block's JavaScript is built with `@wordpress/scripts`. Its readable source is published at https://github.com/JCO-Digital/superquest-wordpress-plugin.

== Installation ==

1. Install the plugin from the Plugins screen, or upload the plugin folder to `/wp-content/plugins/`.
2. Activate SuperQuest.
3. Open **SuperQuest → General** and enter your Organisation ID. The quest list is fetched right away.
4. Add the **SuperQuest** block to a post or page and pick a quest, drop the **SuperQuest** widget into an Elementor layout, or place `[superquest id="your-quest-id"]` anywhere a shortcode runs. Site-wide quests are configured under **SuperQuest → Popup**.

== Frequently Asked Questions ==

= Where do I find my Organisation ID? =

In the SuperQuest dashboard, in your organisation's settings.

= The block says no quests were found =

Press **Refresh quests** in the block or on the General screen. If the list stays empty, check the Organisation ID and the message shown above the quest table.

= My quest sits in a template part and does not render =

It does: when a quest is rendered from a template, pattern, Query Loop or an Elementor Theme Builder template, the loader is added at the end of the page instead of in the head. Only the hints that open the connection to SuperQuest early are skipped.

= How do I use the shortcode? =

Place `[superquest id="your-quest-id"]` on its own line. The quest ID is shown next to each quest on the **SuperQuest → General** screen. The optional `class` attribute adds your own class names.

= How do I set the popup language with WPML or another multilingual plugin? =

Return the language slug from the `superquest_locale` filter:

`add_filter( 'superquest_locale', fn() => apply_filters( 'wpml_current_language', '' ) );`

= Does the plugin set cookies? =

The plugin itself does not. The SuperQuest application loaded from files.jquest.fi may store data in the visitor's browser; see the SuperQuest privacy policy.

== Screenshots ==

1. The SuperQuest block with a quest selected.
2. General settings with the organisation's quests.
3. Popup settings.
4. Usage overview.

== Changelog ==

= 1.1.3 (2026-12-23) =

* Fix: loader - stop preloading the quest bundle
* Documentation: readme - mark as tested up to WordPress 7.2
* Documentation: readme - drop viewport loading and the load options

= 1.1.2 (2026-10-06) =

* Fix: loader - print module preloads after the import map
* Update readme.txt
* Update readme.txt
* Update readme.txt

= v1.1.1 (2026-09-22) =

* CI: github - replace workflow actions with unified release pipeline

= v1.1.0 (2026-09-22) =

* Feature: embed - add shortcode and Elementor widget support
* CI: github - add workflow step to create GitHub release
* Maintenance: config - ignore foonver.toml in distribution
* Maintenance: wordpress - add plugin branding assets

= v1.0.3 (2026-09-21) =

* Maintenance: config - configure changelog generation in foonver

= v1.0.2 (2026-09-21) =

* Documentation: readme - update plugin domain and tags

= v1.0.1 (2026-09-21) =

* Feature: quest - redesign block editor UI and improve quest selection experience
* Feature: plugin - add SuperQuest integration for WordPress
* Fix: plugin - update plugin URI to superquest.fi
* Fix: quests - increase API request timeout
* Refactor: quest - replace custom card with WordPress placeholder
* Documentation: readme - update terms and privacy policy URLs
* CI: github - nest distribution build directory for plugin check
* Maintenance: config - add foonver configuration file
* Maintenance: wordpress - add plugin branding assets
* Maintenance: quest - update block description and formatting
* Maintenance: includes - rename PHP classes to follow WordPress coding standards
