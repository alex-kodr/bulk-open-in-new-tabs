=== Bulk Open in New Tabs ===
Contributors: kodr
Tags: bulk action, open in new tab, admin, productivity, taxonomy
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a bulk action to open selected posts, pages, products, and taxonomy terms in new browser tabs, right from the admin list tables.

== Description ==

Bulk Open in New Tabs adds an "Open all" bulk action to the list tables of any post type or taxonomy you enable. Select multiple items, choose "Open all" from the bulk actions dropdown, and each selected item's edit screen opens in its own new browser tab.

Features:

* Adds a configurable "Open all" bulk action to post type list tables (posts, pages, products, custom post types, etc.)
* Adds the same bulk action to taxonomy term list tables (categories, tags, product categories, etc.)
* Settings page under Settings > Bulk Open in New Tabs to choose exactly which post types and taxonomies should have the action available
* No front-end impact — admin only

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/bulk-open-in-new-tabs` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > Bulk Open in New Tabs and select the post types and taxonomies you want to enable.
4. Visit the relevant list table, select items, and choose "Open all" from the bulk actions dropdown.

== Frequently Asked Questions ==

= Does this work with custom post types? =

Yes. Any public post type registered with `show_ui` support can be enabled from the settings page.

= Does this work with custom taxonomies? =

Yes. Any public taxonomy registered with `show_ui` support can be enabled from the settings page.

= Why didn't all my tabs open? =

Most browsers block multiple pop-ups opened at once by default. Allow pop-ups for your site's admin URL to permit all tabs to open.

== Changelog ==

= 2.0 =
* Renamed plugin to Bulk Open in New Tabs
* Added settings page to configure enabled post types and taxonomies
* Added support for opening taxonomy terms in new tabs

= 1.0 =
* Initial release
