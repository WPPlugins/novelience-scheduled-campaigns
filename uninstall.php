<?php
/**
 * Removes every Novelience Scheduled Campaigns campaign and its metadata.
 *
 * Campaign Overlay Manager keeps its own campaigns; they are never touched here.
 *
 * @author Novelience
 */

declare(strict_types=1);

defined('WP_UNINSTALL_PLUGIN') || exit;

global $wpdb;

// Every status counts, trash and auto-draft included: get_posts() with post_status 'any' skips them, so a record trashed or opened through Add New would outlive the uninstall. Only rows of this plugin's own post type are selected.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time uninstall lookup of this plugin's post type in every status.
$novelience_scheduled_campaigns_ids = array_map('intval', (array) $wpdb->get_col($wpdb->prepare('SELECT ID FROM %i WHERE post_type = %s', $wpdb->posts, 'novelience_campaign')));
foreach ($novelience_scheduled_campaigns_ids as $novelience_scheduled_campaigns_id) {
    wp_delete_post((int) $novelience_scheduled_campaigns_id, true);
}
