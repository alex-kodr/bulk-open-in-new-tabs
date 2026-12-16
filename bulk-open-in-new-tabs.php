<?php
/**
 * Plugin Name: Bulk Open in New Tabs
 * Plugin URI: https://kodr.io/plugins/bulk-open-in-new-tabs/
 * Description: Adds a bulk action that opens selected items (posts, pages, products, taxonomy terms, etc.) in new browser tabs. Configure which post types and taxonomies to enable in Settings.
 * Version: 2.0
 * Requires at least: 5.8
 * Requires PHP: 7.2
 * Author: Kodr
 * Author URI: https://kodr.io/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: bulk-open-in-new-tabs
 */

if (!defined('ABSPATH')) exit;

/**
 * Get enabled post types from settings
 */
function oba_get_enabled_post_types() {
	$defaults = array('product'); // Default to product for backwards compatibility
	return get_option('oba_enabled_post_types', $defaults);
}

/**
 * Get enabled taxonomies from settings
 */
function oba_get_enabled_taxonomies() {
	return get_option('oba_enabled_taxonomies', array());
}

/**
 * Add settings page to WordPress admin menu
 */
add_action('admin_menu', function() {
	add_options_page(
		'Bulk Open in New Tabs Settings',
		'Bulk Open in New Tabs',
		'manage_options',
		'bulk-open-in-new-tabs',
		'oba_render_settings_page'
	);
});

/**
 * Render the settings page
 */
function oba_render_settings_page() {
	// Handle form submission
	if (isset($_POST['oba_save_settings']) && check_admin_referer('oba_settings_nonce')) {
		$post_types = isset($_POST['oba_post_types']) ? array_map('sanitize_text_field', $_POST['oba_post_types']) : array();
		$taxonomies = isset($_POST['oba_taxonomies']) ? array_map('sanitize_text_field', $_POST['oba_taxonomies']) : array();
		
		update_option('oba_enabled_post_types', $post_types);
		update_option('oba_enabled_taxonomies', $taxonomies);
		
		echo '<div class="notice notice-success is-dismissible"><p>Settings saved successfully!</p></div>';
	}
	
	$enabled_post_types = oba_get_enabled_post_types();
	$enabled_taxonomies = oba_get_enabled_taxonomies();
	
	// Get all public post types
	$post_types = get_post_types(array('show_ui' => true), 'objects');
	
	// Get all public taxonomies
	$taxonomies = get_taxonomies(array('show_ui' => true), 'objects');
	
	?>
	<div class="wrap">
		<h1>Bulk Open in New Tabs Settings</h1>
		<p>Select which post types and taxonomies should have the "Open all" bulk action available.</p>
		
		<form method="post" action="">
			<?php wp_nonce_field('oba_settings_nonce'); ?>
			
			<h2>Post Types</h2>
			<p>Check the post types where you want the "Open all" bulk action to appear:</p>
			<table class="form-table">
				<tbody>
					<?php foreach ($post_types as $post_type): ?>
						<tr>
							<th scope="row">
								<label>
									<input 
										type="checkbox" 
										name="oba_post_types[]" 
										value="<?php echo esc_attr($post_type->name); ?>"
										<?php checked(in_array($post_type->name, $enabled_post_types)); ?>
									/>
									<?php echo esc_html($post_type->labels->name); ?>
								</label>
							</th>
							<td>
								<code><?php echo esc_html($post_type->name); ?></code>
								<?php if ($post_type->description): ?>
									<p class="description"><?php echo esc_html($post_type->description); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			
			<h2>Taxonomies</h2>
			<p>Check the taxonomies where you want the "Open all" bulk action to appear:</p>
			<table class="form-table">
				<tbody>
					<?php foreach ($taxonomies as $taxonomy): ?>
						<tr>
							<th scope="row">
								<label>
									<input 
										type="checkbox" 
										name="oba_taxonomies[]" 
										value="<?php echo esc_attr($taxonomy->name); ?>"
										<?php checked(in_array($taxonomy->name, $enabled_taxonomies)); ?>
									/>
									<?php echo esc_html($taxonomy->labels->name); ?>
								</label>
							</th>
							<td>
								<code><?php echo esc_html($taxonomy->name); ?></code>
								<?php if ($taxonomy->description): ?>
									<p class="description"><?php echo esc_html($taxonomy->description); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			
			<?php submit_button('Save Settings', 'primary', 'oba_save_settings'); ?>
		</form>
	</div>
	
	<style>
		.form-table th {
			width: 300px;
			padding-left: 0;
		}
		.form-table label {
			font-weight: 600;
		}
	</style>
	<?php
}

/**
 * Dynamically add bulk actions to enabled post types
 */
add_action('admin_init', function() {
	$enabled_post_types = oba_get_enabled_post_types();
	
	foreach ($enabled_post_types as $post_type) {
		// Add bulk action to post type list
		add_filter("bulk_actions-edit-{$post_type}", function($actions) {
			$actions['open_all_items'] = __('Open all', 'bulk-open-in-new-tabs');
			return $actions;
		});
		
		// Handle bulk action for post type
		add_filter("handle_bulk_actions-edit-{$post_type}", function($redirect_url, $action, $post_ids) {
			if ($action === 'open_all_items' && !empty($post_ids)) {
				$ids = implode(',', array_map('intval', $post_ids));
				$redirect_url = add_query_arg('open_items', $ids, $redirect_url);
			}
			return $redirect_url;
		}, 10, 3);
	}
	
	// Add bulk actions for taxonomies
	$enabled_taxonomies = oba_get_enabled_taxonomies();
	
	foreach ($enabled_taxonomies as $taxonomy) {
		// Add bulk action to taxonomy list
		add_filter("bulk_actions-edit-{$taxonomy}", function($actions) {
			$actions['open_all_terms'] = __('Open all', 'bulk-open-in-new-tabs');
			return $actions;
		});
		
		// Handle bulk action for taxonomy
		add_filter("handle_bulk_actions-edit-{$taxonomy}", function($redirect_url, $action, $term_ids) use ($taxonomy) {
			if ($action === 'open_all_terms' && !empty($term_ids) && taxonomy_exists($taxonomy)) {
				$ids = implode(',', array_map('intval', $term_ids));
				$redirect_url = add_query_arg('open_terms', $ids, $redirect_url);
				$redirect_url = add_query_arg('open_taxonomy', $taxonomy, $redirect_url);
			}
			return $redirect_url;
		}, 10, 3);
	}
});

/**
 * Output JavaScript to open items in new tabs (for post types)
 */
add_action('admin_notices', function() {
	if (!isset($_GET['open_items'])) {
		return;
	}
	
	$screen = get_current_screen();
	if (!$screen) return;
	
	$ids = array_filter(array_map('intval', explode(',', $_GET['open_items'])));
	if (empty($ids)) return;
	
	$edit_urls = array_map(function($id) {
		return admin_url('post.php?post=' . $id . '&action=edit');
	}, $ids);
	
	?>
	<script>
		(function() {
			const urls = <?php echo json_encode($edit_urls); ?>;
			
			urls.forEach(url => {
				window.open(url, '_blank');
			});
			
			if (history.replaceState) {
				const cleanUrl = window.location.href.split('&open_items')[0];
				history.replaceState(null, '', cleanUrl);
			}
		})();
	</script>
	<div class="notice notice-success is-dismissible">
		<p><?php echo count($ids); ?> item(s) opened in new tabs.</p>
	</div>
	<?php
});

/**
 * Output JavaScript to open taxonomy terms in new tabs
 */
add_action('admin_notices', function() {
	if (!isset($_GET['open_terms']) || !isset($_GET['open_taxonomy'])) {
		return;
	}
	
	$screen = get_current_screen();
	if (!$screen) return;
	
	$term_ids = array_filter(array_map('intval', explode(',', $_GET['open_terms'])));
	$taxonomy = sanitize_text_field($_GET['open_taxonomy']);
	
	if (empty($term_ids) || empty($taxonomy) || !taxonomy_exists($taxonomy)) return;
	
	$edit_urls = array_map(function($term_id) use ($taxonomy) {
		return admin_url('term.php?taxonomy=' . urlencode($taxonomy) . '&tag_ID=' . $term_id);
	}, $term_ids);
	
	?>
	<script>
		(function() {
			const urls = <?php echo json_encode($edit_urls); ?>;
			
			urls.forEach(url => {
				window.open(url, '_blank');
			});
			
			if (history.replaceState) {
				let cleanUrl = window.location.href.split('&open_terms')[0];
				cleanUrl = cleanUrl.split('&open_taxonomy')[0];
				history.replaceState(null, '', cleanUrl);
			}
		})();
	</script>
	<div class="notice notice-success is-dismissible">
		<p><?php echo count($term_ids); ?> term(s) opened in new tabs.</p>
	</div>
	<?php
});

/**
 * Add settings link on plugins page
 */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function($links) {
	$settings_link = '<a href="' . admin_url('options-general.php?page=bulk-open-in-new-tabs') . '">Settings</a>';
	array_unshift($links, $settings_link);
	return $links;
});
