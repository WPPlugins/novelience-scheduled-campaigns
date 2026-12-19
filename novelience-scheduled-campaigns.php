<?php
/**
 * Plugin Name: Novelience Scheduled Campaigns
 * Description: Publishes scheduled, accessible campaign dialogs written in the block editor, without a theme dependency.
 * Version: 1.2.9
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Novelience
 * Author URI: https://novelience.com/
 * Text Domain: novelience-scheduled-campaigns
 * Domain Path: /languages
 * License: GPL-2.0-or-later
 *
 * Developed and maintained by Novelience.
 * @author Novelience
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const NOVELIENCE_SCHEDULED_CAMPAIGNS_VERSION = '1.2.9';
const NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE = 'novelience_campaign';
const NOVELIENCE_SCHEDULED_CAMPAIGNS_ADVANCED_URL = 'https://novelience.com/produits/campagnes-planifiees/';
const NOVELIENCE_SCHEDULED_CAMPAIGNS_ADVANCED_URL_EN = 'https://novelience.com/en/produits/campagnes-planifiees/';

/**
 * Register the bundled catalogs only where Core cannot discover Domain Path.
 *
 * WordPress 6.3–6.7 do not register this header during plugin bootstrap. Network
 * activation also misses it before WordPress 7.2. Registration only supplies a
 * path; Core's JIT loader reads the catalog when a translated string is needed.
 */
function novelience_scheduled_campaigns_register_translation_path(): void
{
    global $wp_version, $wp_textdomain_registry;

    if (version_compare((string) $wp_version, '6.8', '>=')) {
        if (!is_multisite() || version_compare((string) $wp_version, '7.2', '>=')) {
            return;
        }

        $networkPlugins = get_site_option('active_sitewide_plugins', []);
        if (!is_array($networkPlugins) || !isset($networkPlugins[plugin_basename(__FILE__)])) {
            return;
        }
    }

    if (!$wp_textdomain_registry instanceof WP_Textdomain_Registry) {
        return;
    }

    $wp_textdomain_registry->set_custom_path('novelience-scheduled-campaigns', __DIR__ . '/languages');

    // In WordPress 6.3, the last matching registry path can win. Pin each locale that has a WordPress.org language pack to that pack, so the bundled catalogs only serve the other locales.
    $packs = glob(WP_LANG_DIR . '/plugins/novelience-scheduled-campaigns-*.mo') ?: [];
    if (version_compare((string) $wp_version, '6.5', '>=')) {
        $packs = array_merge($packs, glob(WP_LANG_DIR . '/plugins/novelience-scheduled-campaigns-*.l10n.php') ?: []);
    }
    foreach ($packs as $pack) {
        $locale = preg_replace('/^novelience-scheduled-campaigns-|\.(?:mo|l10n\.php)$/', '', basename($pack));
        if (is_string($locale) && preg_match('/^[a-z]{2,3}(?:_[A-Za-z0-9]+)*$/', $locale) === 1) {
            $wp_textdomain_registry->set('novelience-scheduled-campaigns', $locale, WP_LANG_DIR . '/plugins/');
        }
    }
}

novelience_scheduled_campaigns_register_translation_path();

/** Whether Campaign Overlay Manager, the advanced edition, is active. */
function novelience_scheduled_campaigns_advanced_edition_active(): bool
{
    return function_exists('wp_campaign_overlay_contexts');
}

/**
 * Address of the advanced edition page on novelience.com: the French page for French locales, the English page otherwise.
 *
 * @param string $part 'compare' for the features of the advanced edition, 'offers' for its plans.
 */
function novelience_scheduled_campaigns_advanced_url(string $part): string
{
    $french = strpos(determine_locale(), 'fr') === 0;
    $url = $french ? NOVELIENCE_SCHEDULED_CAMPAIGNS_ADVANCED_URL : NOVELIENCE_SCHEDULED_CAMPAIGNS_ADVANCED_URL_EN;
    if ($part === 'compare') {
        return $url . ($french ? '#fonctions' : '#features');
    }
    return $url . '#offres';
}

/** Prints the explanation of the switch to the advanced edition and the two links to its page. */
function novelience_scheduled_campaigns_advanced_links(): void
{
    $locale = determine_locale();
    $note = strpos($locale, 'fr') === 0 || strpos($locale, 'en') === 0 ? '' : ' ' . __('(page in English)', 'novelience-scheduled-campaigns');
    echo '<p>' . esc_html__('Campaign Overlay Manager keeps its own campaigns: nothing is copied automatically, so recreate there the campaigns you want to keep. Both plugins can stay active meanwhile: on a page where Campaign Overlay Manager shows a campaign, this edition stays silent.', 'novelience-scheduled-campaigns') . '</p>';
    printf(
        '<p><a class="button button-secondary" href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a> <a href="%4$s" target="_blank" rel="noopener">%5$s<span class="screen-reader-text"> %3$s</span></a>%6$s</p>',
        esc_url(novelience_scheduled_campaigns_advanced_url('offers')),
        esc_html__('Discover Campaign Overlay Manager', 'novelience-scheduled-campaigns'),
        esc_html__('(opens in a new tab)', 'novelience-scheduled-campaigns'),
        esc_url(novelience_scheduled_campaigns_advanced_url('compare')),
        esc_html__('Compare the editions', 'novelience-scheduled-campaigns'),
        esc_html($note)
    );
}

add_action('init', static function (): void {
    register_post_type(NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE, [
        'labels' => [
            'name' => __('Campaigns', 'novelience-scheduled-campaigns'),
            'singular_name' => __('Campaign', 'novelience-scheduled-campaigns'),
            // With Campaign Overlay Manager active, both menus would read Campaigns: this one takes the plugin's own name.
            'menu_name' => novelience_scheduled_campaigns_advanced_edition_active() ? __('Scheduled campaigns', 'novelience-scheduled-campaigns') : __('Campaigns', 'novelience-scheduled-campaigns'),
            'add_new' => __('Add campaign', 'novelience-scheduled-campaigns'),
            'add_new_item' => __('Add campaign', 'novelience-scheduled-campaigns'),
            'edit_item' => __('Edit campaign', 'novelience-scheduled-campaigns'),
            'new_item' => __('New campaign', 'novelience-scheduled-campaigns'),
            'all_items' => __('All campaigns', 'novelience-scheduled-campaigns'),
            'search_items' => __('Search campaigns', 'novelience-scheduled-campaigns'),
            'not_found' => __('No campaigns yet.', 'novelience-scheduled-campaigns'),
            'not_found_in_trash' => __('No campaigns in the trash.', 'novelience-scheduled-campaigns'),
            'item_published' => __('Campaign published.', 'novelience-scheduled-campaigns'),
            'item_updated' => __('Campaign updated.', 'novelience-scheduled-campaigns'),
            'item_reverted_to_draft' => __('Campaign reverted to draft.', 'novelience-scheduled-campaigns'),
            'items_list' => __('Campaigns list', 'novelience-scheduled-campaigns'),
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => ['title', 'editor', 'revisions'],
        'show_in_rest' => true,
    ]);

    wp_register_script(
        'novelience-scheduled-campaigns',
        plugins_url('assets/campaign.js', __FILE__),
        [],
        NOVELIENCE_SCHEDULED_CAMPAIGNS_VERSION,
        true
    );
    wp_register_style(
        'novelience-scheduled-campaigns',
        plugins_url('assets/campaign.css', __FILE__),
        [],
        NOVELIENCE_SCHEDULED_CAMPAIGNS_VERSION
    );
});

function novelience_scheduled_campaigns_local_value(string $utc): string
{
    if ($utc === '') {
        return '';
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $utc, new DateTimeZone('UTC'));
    return $date instanceof DateTimeImmutable ? $date->setTimezone(wp_timezone())->format('Y-m-d\TH:i') : '';
}

function novelience_scheduled_campaigns_utc_value(string $local): string
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $local, wp_timezone());
    return $date instanceof DateTimeImmutable && $date->format('Y-m-d\TH:i') === $local
        ? $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s')
        : '';
}

/** A stored UTC value formatted with the site date and time formats, in the site timezone. */
function novelience_scheduled_campaigns_display_date(string $utc): string
{
    $timestamp = strtotime($utc . ' UTC');
    return $timestamp === false ? '' : (string) wp_date(get_option('date_format') . ' ' . get_option('time_format'), $timestamp);
}

/** Name of the site timezone as the administrator set it in Settings > General. */
function novelience_scheduled_campaigns_timezone_label(): string
{
    $name = wp_timezone_string();
    return preg_match('/^[+-]\d{2}:\d{2}$/', $name) === 1 ? 'UTC' . $name : $name;
}

/**
 * The published campaigns that are running now, most recently published first; the front end shows the first one.
 *
 * @return list<WP_Post>
 */
function novelience_scheduled_campaigns_running(string $now): array
{
    return get_posts(['post_type' => NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE, 'post_status' => 'publish', 'numberposts' => 1, 'orderby' => 'date', 'order' => 'DESC', 'meta_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Scheduling is stored as post metadata for a small private post type.
        'relation' => 'AND',
        ['key' => '_novelience_campaign_starts_at', 'value' => $now, 'compare' => '<=', 'type' => 'DATETIME'],
        ['key' => '_novelience_campaign_ends_at', 'value' => $now, 'compare' => '>=', 'type' => 'DATETIME'],
    ]]);
}

/**
 * What visitors get from a campaign right now, in words an editor understands.
 *
 * @return array{code: string, label: string}
 */
function novelience_scheduled_campaigns_status(WP_Post $campaign): array
{
    $starts = (string) get_post_meta($campaign->ID, '_novelience_campaign_starts_at', true);
    $ends = (string) get_post_meta($campaign->ID, '_novelience_campaign_ends_at', true);
    if ($campaign->post_status !== 'publish') {
        return ['code' => 'draft', 'label' => __('Not published: visitors do not see it', 'novelience-scheduled-campaigns')];
    }
    if ($starts === '' || $ends === '') {
        return ['code' => 'invalid', 'label' => __('Inactive: set a start and an end', 'novelience-scheduled-campaigns')];
    }
    $now = gmdate('Y-m-d H:i:s');
    if ($now < $starts) {
        /* translators: %s: start date and time. */
        return ['code' => 'scheduled', 'label' => sprintf(__('Scheduled: starts on %s', 'novelience-scheduled-campaigns'), novelience_scheduled_campaigns_display_date($starts))];
    }
    if ($now > $ends) {
        /* translators: %s: end date and time. */
        return ['code' => 'ended', 'label' => sprintf(__('Ended on %s', 'novelience-scheduled-campaigns'), novelience_scheduled_campaigns_display_date($ends))];
    }
    $running = novelience_scheduled_campaigns_running($now);
    if (isset($running[0]) && $running[0]->ID !== $campaign->ID) {
        return ['code' => 'waiting', 'label' => __('Running but hidden: a more recently published campaign is shown', 'novelience-scheduled-campaigns')];
    }
    return ['code' => 'shown', 'label' => __('Running: shown to visitors', 'novelience-scheduled-campaigns')];
}

/** Address of the front-end preview of one campaign, for its editors only. */
function novelience_scheduled_campaigns_preview_url(int $campaignId): string
{
    return add_query_arg([
        'novelience_campaign_preview' => $campaignId,
        'novelience_campaign_nonce' => wp_create_nonce('novelience_campaign_preview_' . $campaignId),
    ], home_url('/'));
}

/**
 * The campaign requested for preview, false when a preview was requested but cannot be shown, null otherwise.
 *
 * A preview needs a signed-in user who can edit that campaign and a fresh token for it. It ignores the schedule, the session frequency and the excluded pages, and it never changes what visitors get.
 *
 * @return WP_Post|false|null
 */
function novelience_scheduled_campaigns_preview_request()
{
    // phpcs:disable WordPress.Security.NonceVerification.Recommended -- The token is verified below, against the requested campaign.
    if (!isset($_GET['novelience_campaign_preview'])) {
        return null;
    }
    $campaignId = absint(wp_unslash($_GET['novelience_campaign_preview']));
    $nonce = isset($_GET['novelience_campaign_nonce']) ? sanitize_text_field(wp_unslash($_GET['novelience_campaign_nonce'])) : '';
    // phpcs:enable WordPress.Security.NonceVerification.Recommended
    if (!is_user_logged_in()) {
        return null;
    }
    $campaign = $campaignId > 0 ? get_post($campaignId) : null;
    if (!$campaign instanceof WP_Post || $campaign->post_type !== NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE || $campaign->post_status === 'trash'
        || !wp_verify_nonce($nonce, 'novelience_campaign_preview_' . $campaignId) || !current_user_can('edit_post', $campaignId)) {
        return false;
    }
    return $campaign;
}

add_action('template_redirect', static function (): void {
    if (novelience_scheduled_campaigns_preview_request() !== null) {
        nocache_headers();
    }
});

add_action('add_meta_boxes_' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE, static function (): void {
    add_meta_box(
        'novelience-scheduled-campaigns-schedule',
        __('Schedule', 'novelience-scheduled-campaigns'),
        static function (WP_Post $post): void {
            $starts = novelience_scheduled_campaigns_local_value((string) get_post_meta($post->ID, '_novelience_campaign_starts_at', true));
            $ends = novelience_scheduled_campaigns_local_value((string) get_post_meta($post->ID, '_novelience_campaign_ends_at', true));
            $rejected = get_post_meta($post->ID, '_novelience_campaign_schedule_rejected', true);
            wp_nonce_field('novelience_scheduled_campaigns_save_' . $post->ID, 'novelience_scheduled_campaigns_nonce');
            echo '<div class="novelience-scheduled-campaigns-box">';
            if (get_post_meta($post->ID, '_novelience_campaign_schedule_invalid', true) === '1') {
                echo '<div class="notice notice-error inline" role="alert"><p>';
                if ($starts !== '' && $ends !== '') {
                    esc_html_e('The last dates entered were not saved because the end was not after the start. The campaign keeps the schedule shown below.', 'novelience-scheduled-campaigns');
                } else {
                    esc_html_e('The campaign is inactive: the last dates entered were not valid. Enter a start and an end after it.', 'novelience-scheduled-campaigns');
                }
                echo '</p></div>';
                if (is_array($rejected) && $starts === '' && $ends === '') {
                    $starts = isset($rejected['starts']) ? (string) $rejected['starts'] : '';
                    $ends = isset($rejected['ends']) ? (string) $rejected['ends'] : '';
                }
            }
            /* translators: %s: name of the site timezone, for example Europe/Paris. */
            $zone = sprintf(__('Site time (%s)', 'novelience-scheduled-campaigns'), novelience_scheduled_campaigns_timezone_label());
            ?>
            <p><label for="novelience-campaign-starts"><strong><?php esc_html_e('Start', 'novelience-scheduled-campaigns'); ?></strong></label><br><input id="novelience-campaign-starts" name="novelience_campaign_starts_at" type="datetime-local" value="<?php echo esc_attr($starts); ?>" aria-describedby="novelience-campaign-schedule-help"></p>
            <p><label for="novelience-campaign-ends"><strong><?php esc_html_e('End', 'novelience-scheduled-campaigns'); ?></strong></label><br><input id="novelience-campaign-ends" name="novelience_campaign_ends_at" type="datetime-local" value="<?php echo esc_attr($ends); ?>" min="<?php echo esc_attr($starts); ?>" aria-describedby="novelience-campaign-schedule-help novelience-campaign-schedule-error"></p>
            <p class="novelience-scheduled-campaigns-error" id="novelience-campaign-schedule-error" role="alert" hidden><?php esc_html_e('The end must be after the start. This campaign cannot be saved until the dates are corrected.', 'novelience-scheduled-campaigns'); ?></p>
            <p class="description" id="novelience-campaign-schedule-help"><?php echo esc_html($zone); ?>. <?php esc_html_e('The campaign is shown from the start until the end. When several campaigns overlap, only the most recently published one is shown.', 'novelience-scheduled-campaigns'); ?></p>
            <h4><?php esc_html_e('Who sees it', 'novelience-scheduled-campaigns'); ?></h4>
            <ul>
                <li><?php esc_html_e('Visitors who are not signed in, once per browser session.', 'novelience-scheduled-campaigns'); ?></li>
                <li><?php esc_html_e('Never on the cart, checkout and account pages, nor in the administration.', 'novelience-scheduled-campaigns'); ?></li>
                <li><?php esc_html_e('Not you while you are signed in: use the preview, or a private browser window.', 'novelience-scheduled-campaigns'); ?></li>
            </ul>
            <p><a class="button" href="<?php echo esc_url(novelience_scheduled_campaigns_preview_url($post->ID)); ?>" target="_blank" rel="noopener"><?php esc_html_e('Preview on the site', 'novelience-scheduled-campaigns'); ?><span class="screen-reader-text"> <?php esc_html_e('(opens in a new tab)', 'novelience-scheduled-campaigns'); ?></span></a></p>
            <p class="description"><?php esc_html_e('The preview shows the last saved version, to you only. Visitors are not affected.', 'novelience-scheduled-campaigns'); ?></p>
            <?php
            echo '</div>';
        },
        NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE,
        'side',
        'default'
    );
});

add_action('save_post_' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE, static function (int $postId): void {
    if (wp_is_post_autosave($postId) || wp_is_post_revision($postId) || !current_user_can('edit_post', $postId)) {
        return;
    }
    $nonce = sanitize_text_field(wp_unslash((string) ($_POST['novelience_scheduled_campaigns_nonce'] ?? '')));
    if (!wp_verify_nonce($nonce, 'novelience_scheduled_campaigns_save_' . $postId)) {
        return;
    }
    $startsInput = sanitize_text_field(wp_unslash((string) ($_POST['novelience_campaign_starts_at'] ?? '')));
    $endsInput = sanitize_text_field(wp_unslash((string) ($_POST['novelience_campaign_ends_at'] ?? '')));
    if ($startsInput === '' && $endsInput === '') {
        // Both dates cleared on purpose: the campaign stops being shown until a new period is entered.
        delete_post_meta($postId, '_novelience_campaign_starts_at');
        delete_post_meta($postId, '_novelience_campaign_ends_at');
        delete_post_meta($postId, '_novelience_campaign_schedule_invalid');
        delete_post_meta($postId, '_novelience_campaign_schedule_rejected');
        return;
    }
    $starts = novelience_scheduled_campaigns_utc_value($startsInput);
    $ends = novelience_scheduled_campaigns_utc_value($endsInput);
    if ($starts === '' || $ends === '' || $ends <= $starts) {
        // A refused period never erases the schedule already saved; the refused entry is kept to be shown again in the editor.
        update_post_meta($postId, '_novelience_campaign_schedule_invalid', '1');
        update_post_meta($postId, '_novelience_campaign_schedule_rejected', ['starts' => $startsInput, 'ends' => $endsInput]);
        return;
    }
    update_post_meta($postId, '_novelience_campaign_starts_at', $starts);
    update_post_meta($postId, '_novelience_campaign_ends_at', $ends);
    delete_post_meta($postId, '_novelience_campaign_schedule_invalid');
    delete_post_meta($postId, '_novelience_campaign_schedule_rejected');
});

add_action('admin_notices', static function (): void {
    global $post;
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen instanceof WP_Screen && $screen->base === 'edit' && $screen->post_type === NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE) {
        $counts = (array) wp_count_posts(NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE);
        unset($counts['auto-draft']);
        if (array_sum(array_map('intval', $counts)) === 0) {
            echo '<div class="notice notice-info novelience-scheduled-campaigns-start"><h2>' . esc_html__('Show your first campaign', 'novelience-scheduled-campaigns') . '</h2><ol>';
            echo '<li>' . esc_html__('Add a campaign: write its title and content in the editor, like a page.', 'novelience-scheduled-campaigns') . '</li>';
            echo '<li>' . esc_html__('In the Schedule box, enter a start and an end, then publish.', 'novelience-scheduled-campaigns') . '</li>';
            echo '<li>' . esc_html__('Check it with Preview on the site: you are signed in, so the site itself does not show it to you.', 'novelience-scheduled-campaigns') . '</li>';
            echo '</ol><p><a class="button button-primary" href="' . esc_url(admin_url('post-new.php?post_type=' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE)) . '">' . esc_html__('Add campaign', 'novelience-scheduled-campaigns') . '</a></p></div>';
        } else {
            echo '<div class="notice notice-info novelience-scheduled-campaigns-hint"><p>' . esc_html__('Campaigns are shown to visitors who are not signed in, once per browser session. To see one while signed in, use Preview under its title.', 'novelience-scheduled-campaigns') . '</p></div>';
        }
        if (novelience_scheduled_campaigns_advanced_edition_active()) {
            echo '<div class="notice notice-info"><p>' . esc_html__('Campaign Overlay Manager is also active: its campaigns are under its own Campaigns menu. On a page where it shows a campaign, the campaigns listed here stay hidden.', 'novelience-scheduled-campaigns') . '</p></div>';
        }
        return;
    }
    $postId = $post instanceof WP_Post ? $post->ID : 0;
    if ($postId > 0
        && get_post_type($postId) === NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE
        && get_post_meta($postId, '_novelience_campaign_schedule_invalid', true) === '1') {
        echo '<div class="notice notice-error"><p>' . esc_html__('The last dates entered for this campaign were not saved: the end must be after the start.', 'novelience-scheduled-campaigns') . '</p></div>';
    }
});

add_filter('post_updated_messages', static function (array $messages): array {
    $saved = __('Campaign updated.', 'novelience-scheduled-campaigns');
    $messages[NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE] = [
        0 => '',
        1 => $saved,
        4 => $saved,
        6 => __('Campaign published.', 'novelience-scheduled-campaigns'),
        7 => __('Campaign saved.', 'novelience-scheduled-campaigns'),
        8 => __('Campaign submitted.', 'novelience-scheduled-campaigns'),
        10 => __('Campaign draft updated.', 'novelience-scheduled-campaigns'),
    ];
    return $messages;
});

add_filter('manage_' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE . '_posts_columns', static function (array $columns): array {
    $result = [];
    foreach ($columns as $key => $label) {
        if ($key === 'date') {
            $result['novelience_campaign_schedule'] = __('Schedule and status', 'novelience-scheduled-campaigns');
        }
        $result[$key] = $label;
    }
    return $result;
});

add_action('manage_' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE . '_posts_custom_column', static function (string $column, int $postId): void {
    $campaign = get_post($postId);
    if ($column !== 'novelience_campaign_schedule' || !$campaign instanceof WP_Post) {
        return;
    }
    $status = novelience_scheduled_campaigns_status($campaign);
    printf('<strong class="novelience-scheduled-campaigns-status novelience-scheduled-campaigns-status-%1$s">%2$s</strong>', esc_attr($status['code']), esc_html($status['label']));
    $starts = (string) get_post_meta($postId, '_novelience_campaign_starts_at', true);
    $ends = (string) get_post_meta($postId, '_novelience_campaign_ends_at', true);
    if ($starts !== '' && $ends !== '') {
        /* translators: 1: start date and time, 2: end date and time. */
        echo '<br>' . esc_html(sprintf(__('From %1$s to %2$s', 'novelience-scheduled-campaigns'), novelience_scheduled_campaigns_display_date($starts), novelience_scheduled_campaigns_display_date($ends)));
    }
}, 10, 2);

add_filter('post_row_actions', static function (array $actions, WP_Post $post): array {
    if ($post->post_type === NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE && $post->post_status !== 'trash' && current_user_can('edit_post', $post->ID)) {
        $actions['novelience_campaign_preview'] = sprintf(
            '<a href="%1$s" aria-label="%2$s">%3$s</a>',
            esc_url(novelience_scheduled_campaigns_preview_url($post->ID)),
            /* translators: %s: campaign title. */
            esc_attr(sprintf(__('Preview “%s” on the site', 'novelience-scheduled-campaigns'), get_the_title($post))),
            esc_html__('Preview', 'novelience-scheduled-campaigns')
        );
    }
    return $actions;
}, 10, 2);

add_action('admin_enqueue_scripts', static function (): void {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen instanceof WP_Screen || $screen->post_type !== NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE || !in_array($screen->base, ['edit', 'post'], true)) {
        return;
    }
    wp_enqueue_style('novelience-scheduled-campaigns-admin', plugins_url('assets/admin.css', __FILE__), [], NOVELIENCE_SCHEDULED_CAMPAIGNS_VERSION);
    if ($screen->base === 'post') {
        wp_enqueue_script('novelience-scheduled-campaigns-admin', plugins_url('assets/admin.js', __FILE__), [], NOVELIENCE_SCHEDULED_CAMPAIGNS_VERSION, true);
    }
});

/** Prints one campaign dialog; a preview carries a notice for the editor and is never limited by the session frequency. */
function novelience_scheduled_campaigns_render(WP_Post $campaign, bool $preview): void
{
    $dialogId = 'novelience-campaign-' . $campaign->ID;
    $content = apply_filters('the_content', $campaign->post_content); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Applies the core content filter intentionally.
    $notice = '';
    if ($preview) {
        $status = novelience_scheduled_campaigns_status($campaign);
        $notice = sprintf(
            '<p class="novelience-scheduled-campaign-preview"><strong>%1$s</strong> %2$s %3$s</p>',
            esc_html__('Preview, visible to you only.', 'novelience-scheduled-campaigns'),
            /* translators: %s: campaign status, for example "Running: shown to visitors". */
            esc_html(sprintf(__('Status: %s.', 'novelience-scheduled-campaigns'), $status['label'])),
            esc_html__('Visitors who are not signed in see it once per browser session while it runs.', 'novelience-scheduled-campaigns')
        );
    }
    wp_enqueue_style('novelience-scheduled-campaigns');
    wp_enqueue_script('novelience-scheduled-campaigns');
    printf(
        '<dialog id="%1$s" class="novelience-scheduled-campaign" aria-labelledby="%1$s-title" data-novelience-campaign="%2$s"%6$s><form method="dialog"><button value="close" aria-label="%3$s">×</button></form>%7$s<h2 id="%1$s-title">%4$s</h2>%5$s</dialog>',
        esc_attr($dialogId),
        esc_attr('novelience-campaign:' . $campaign->ID),
        esc_attr__('Close', 'novelience-scheduled-campaigns'),
        esc_html(get_the_title($campaign)),
        wp_kses_post($content),
        $preview ? ' data-novelience-campaign-preview="1"' : '',
        $notice // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped strings above.
    );
}

add_action('wp_footer', static function (): void {
    $preview = novelience_scheduled_campaigns_preview_request();
    if ($preview instanceof WP_Post) {
        novelience_scheduled_campaigns_render($preview, true);
        return;
    }
    if ($preview === false) {
        wp_enqueue_style('novelience-scheduled-campaigns');
        wp_enqueue_script('novelience-scheduled-campaigns');
        printf(
            '<dialog class="novelience-scheduled-campaign" aria-labelledby="novelience-campaign-preview-title" data-novelience-campaign="preview" data-novelience-campaign-preview="1"><form method="dialog"><button value="close" aria-label="%1$s">×</button></form><h2 id="novelience-campaign-preview-title">%2$s</h2><p>%3$s</p></dialog>',
            esc_attr__('Close', 'novelience-scheduled-campaigns'),
            esc_html__('Preview unavailable', 'novelience-scheduled-campaigns'),
            esc_html__('This preview link has expired or your account cannot edit this campaign. Open Preview again from the Campaigns screen.', 'novelience-scheduled-campaigns')
        );
        return;
    }
    // Campaign Overlay Manager, the advanced edition, owns the page when it has shown a campaign.
    if (did_action('wp_campaign_overlay_before_render') > 0) {
        return;
    }
    $excluded = is_admin() || is_user_logged_in();
    if (function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page())) {
        $excluded = true;
    }
    if ((bool) apply_filters('novelience_scheduled_campaigns_request_excluded', $excluded)) {
        return;
    }
    $campaigns = novelience_scheduled_campaigns_running(gmdate('Y-m-d H:i:s'));
    $campaign = $campaigns[0] ?? null;
    if (!$campaign instanceof WP_Post) {
        return;
    }
    novelience_scheduled_campaigns_render($campaign, false);
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), static function (array $links): array {
    $type = get_post_type_object(NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE);
    if ($type instanceof WP_Post_Type && current_user_can($type->cap->edit_posts)) {
        array_unshift(
            $links,
            '<a href="' . esc_url(admin_url('edit.php?post_type=' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE)) . '">' . esc_html__('Campaigns', 'novelience-scheduled-campaigns') . '</a>',
            '<a href="' . esc_url(admin_url('post-new.php?post_type=' . NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE)) . '">' . esc_html__('Add campaign', 'novelience-scheduled-campaigns') . '</a>'
        );
    }
    return $links;
});

add_filter('plugin_row_meta', static function (array $links, string $file): array {
    if ($file === plugin_basename(__FILE__) && !novelience_scheduled_campaigns_advanced_edition_active()) {
        $links[] = sprintf(
            '<a href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a>',
            esc_url(novelience_scheduled_campaigns_advanced_url('offers')),
            esc_html__('Advanced edition', 'novelience-scheduled-campaigns'),
            esc_html__('(opens in a new tab)', 'novelience-scheduled-campaigns')
        );
    }
    return $links;
}, 10, 2);

// The advanced edition is presented in the Help tab of the campaign screens only, after the help on checking a campaign.
add_action('current_screen', static function (WP_Screen $screen): void {
    if ($screen->post_type !== NOVELIENCE_SCHEDULED_CAMPAIGNS_POST_TYPE || !in_array($screen->base, ['edit', 'post'], true)) {
        return;
    }
    $screen->add_help_tab([
        'id' => 'novelience-scheduled-campaigns-check',
        'title' => __('Check that it works', 'novelience-scheduled-campaigns'),
        'callback' => static function (): void {
            echo '<ol><li>' . esc_html__('Publish the campaign with a start in the past and an end in the future.', 'novelience-scheduled-campaigns') . '</li>';
            echo '<li>' . esc_html__('In the Campaigns list, its status reads “Running: shown to visitors”. “Running but hidden” means that a more recently published campaign overlaps it.', 'novelience-scheduled-campaigns') . '</li>';
            echo '<li>' . esc_html__('Click Preview under its title: the campaign opens on the home page, for you only, even outside its period.', 'novelience-scheduled-campaigns') . '</li>';
            echo '<li>' . esc_html__('To see exactly what visitors get, open the site in a private browser window. After closing the campaign, it comes back only in a new browser session.', 'novelience-scheduled-campaigns') . '</li></ol>';
            echo '<p>' . esc_html__('Text, images, buttons and links are shown as written. For safety, form fields and embedded frames such as videos are removed from the dialog: link to a page that holds them instead.', 'novelience-scheduled-campaigns') . '</p>';
        },
    ]);
    if (novelience_scheduled_campaigns_advanced_edition_active()) {
        return;
    }
    $screen->add_help_tab([
        'id' => 'novelience-scheduled-campaigns-advanced',
        'title' => __('Advanced edition', 'novelience-scheduled-campaigns'),
        'callback' => static function (): void {
            echo '<p>' . esc_html__('Campaign Overlay Manager, the advanced edition published by Novelience, adds audience contexts so that each campaign targets the visits it is meant for, one campaign per entry domain with Domain Context Router, and developer filters and actions for selection, eligibility, content, frequency and observability.', 'novelience-scheduled-campaigns') . '</p>';
            novelience_scheduled_campaigns_advanced_links();
        },
    ]);
});
