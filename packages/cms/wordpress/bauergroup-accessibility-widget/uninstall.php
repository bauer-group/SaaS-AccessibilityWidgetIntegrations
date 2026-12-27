<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * The options accessibility_widget_* and bgaw_* stay: they belong to the plugin's
 * versions up to 3.4, which can still be installed.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$bauergroup_accessibility_widget_delete = static function (): void {
    delete_option('bauergroup_accessibility_widget_options');
    delete_option('bauergroup_accessibility_widget_settings_version');
};

if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $bauergroup_accessibility_widget_site_id) {
        switch_to_blog($bauergroup_accessibility_widget_site_id);
        $bauergroup_accessibility_widget_delete();
        restore_current_blog();
    }
} else {
    $bauergroup_accessibility_widget_delete();
}
