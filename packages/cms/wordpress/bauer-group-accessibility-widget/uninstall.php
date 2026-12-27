<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * The options accessibility_widget_* stay: they belong to the plugin's versions
 * up to 3.1, which can still be installed.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$bgaw_delete_settings = static function (): void {
    delete_option('bgaw_options');
    delete_option('bgaw_settings_version');
};

if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $bgaw_site_id) {
        switch_to_blog($bgaw_site_id);
        $bgaw_delete_settings();
        restore_current_blog();
    }
} else {
    $bgaw_delete_settings();
}
