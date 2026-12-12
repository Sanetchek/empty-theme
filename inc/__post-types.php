<?php
/**
 * Theme Settings submenu order.
 */

add_action('admin_menu', 'emptytheme_reorder_theme_settings_menu', 999);
function emptytheme_reorder_theme_settings_menu() {
    global $submenu;

    if (!isset($submenu['emptytheme-general-settings'])) {
        return;
    }

    $original_submenu = $submenu['emptytheme-general-settings'];
    $submenu['emptytheme-general-settings'] = array();

    $new_order = array();

    $settings_slugs = array(
        'emptytheme-general-settings',
        'emptytheme-preloader-settings',
        'emptytheme-scripts-settings',
        'emptytheme-social-share',
    );
    foreach ( $settings_slugs as $slug ) {
        foreach ( $original_submenu as $item ) {
            if ( isset( $item[2] ) && $item[2] === $slug ) {
                $new_order[] = $item;
                break;
            }
        }
    }

    $submenu['emptytheme-general-settings'] = $new_order;
}
