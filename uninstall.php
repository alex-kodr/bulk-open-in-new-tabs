<?php
/**
 * Uninstall handler for Bulk Open in New Tabs.
 *
 * Removes plugin options when the plugin is deleted via the WordPress admin.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

delete_option('oba_enabled_post_types');
delete_option('oba_enabled_taxonomies');
